<?php

namespace App\Models\Concerns;

trait HidesRemovedPhoto
{
    public function visiblePhoto(?string $value): ?string
    {
        if (!$value) {
            return $value;
        }

        $path = parse_url($value, PHP_URL_PATH) ?: $value;
        $name = basename(str_replace('\\', '/', $path));

        return in_array($name, [
            'mv3srZINK4G8g9Z4VBil42a91uG8kocWeaYADBxh.png',
            'OldQT9zkyRMqCyVn3cbazxsAaou0w3o7LMM7MrNT.png',
            '47pcahEWufoFPJkt0vSSIoFaUSwC2kBx2gsU1wW0.png',
            'JvMLQrPC6o0o8gIcaMrbaRTLwwlpMGgElsLWrhvo.png',
            'kemitraan-global.png',
        ], true) ? null : $value;
    }

    public function getImageAttribute($value): ?string
    {
        return $this->visiblePhoto($value);
    }

    public function getBackgroundImageAttribute($value): ?string
    {
        return $this->visiblePhoto($value);
    }

    public function getDetailImageAttribute($value): ?string
    {
        return $this->visiblePhoto($value);
    }
}
