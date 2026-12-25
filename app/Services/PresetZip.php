<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * Builds a personal ZIP of a package's preset files for one buyer.
 * Every .xmp preset gets the buyer's name and order ID in its Lightroom group,
 * plus a licence comment, so a shared copy can be traced back to the order.
 */
class PresetZip
{
    public const LICENSE_BN = 'এই প্রিসেট শুধু ক্রেতার নিজের ব্যক্তিগত ও প্রফেশনাল কাজে ব্যবহারের জন্য। প্রিসেট ফাইল বা ডাউনলোড লিংক অন্য কাউকে দেওয়া, শেয়ার করা, আপলোড করা বা বিক্রি করা নিষেধ। প্রতিটি কপিতে ক্রেতার নাম ও অর্ডার আইডি যুক্ত থাকে।';

    /** Largest ZIP we attach to an email (bigger ones are sent by link only). */
    public const MAX_ATTACH_BYTES = 20 * 1024 * 1024;

    /** Builds the ZIP into a temp file and returns its path. Caller deletes it. */
    public function build(Order $order): string
    {
        $package = $order->package;
        $files = $package->presetFiles();
        if (! $files) {
            throw new RuntimeException('No preset files uploaded for package '.$package->slug);
        }

        $tmp = tempnam(sys_get_temp_dir(), 'llzip');
        $zip = new ZipArchive;
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Could not create ZIP');
        }

        $disk = Storage::disk('local');
        foreach ($files as $rel) {
            $content = $disk->get($package->filesDir().'/'.$rel);
            if (preg_match('/\.xmp$/i', $rel)) {
                $folder = dirname($rel) === '.' ? $package->group_label : basename(dirname($rel));
                $content = self::personalize($content, "{$folder} — {$order->name} ({$order->code})", $order->email, $order->code);
            }
            $zip->addFromString($rel, $content);
        }
        $zip->close();

        return $tmp;
    }

    public function fileName(Order $order): string
    {
        $safe = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', $order->name), '-');

        return preg_replace('/\s+/', '-', $order->package->group_label).'_'.mb_substr($safe, 0, 30).'_'.$order->code.'.zip';
    }

    /** Puts the buyer tag into the preset's Lightroom group and adds a licence comment. */
    public static function personalize(string $xml, string $tag, string $email, string $code): string
    {
        $t = htmlspecialchars($tag, ENT_QUOTES | ENT_XML1, 'UTF-8');

        if (preg_match('/<crs:Group>[\s\S]*?<\/crs:Group>/', $xml)) {
            $xml = preg_replace('/(<crs:Group>[\s\S]*?<rdf:li[^>]*>)[\s\S]*?(<\/rdf:li>)/', '${1}'.addcslashes($t, '\\$').'${2}', $xml, 1);
        } elseif (preg_match('/crs:Group="[^"]*"/', $xml)) {
            $xml = preg_replace('/crs:Group="[^"]*"/', 'crs:Group="'.addcslashes($t, '\\$').'"', $xml, 1);
        } elseif (str_contains($xml, '</crs:Name>')) {
            $group = "</crs:Name>\n   <crs:Group>\n    <rdf:Alt>\n     <rdf:li xml:lang=\"x-default\">{$t}</rdf:li>\n    </rdf:Alt>\n   </crs:Group>";
            $xml = preg_replace('/<\/crs:Name>/', addcslashes($group, '\\$'), $xml, 1);
        }

        $mail = str_replace('--', '-', htmlspecialchars($email, ENT_QUOTES | ENT_XML1, 'UTF-8'));
        $note = "<!-- Licensed to {$mail} | Order {$code} | Limelight Studio. Sharing or reselling is not allowed. -->";

        return preg_replace('/(<x:xmpmeta[^>]*>)/', '${1}'."\n ".addcslashes($note, '\\$'), $xml, 1);
    }
}
