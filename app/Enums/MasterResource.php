<?php

namespace App\Enums;

use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\Hospital;
use App\Models\Region;

enum MasterResource: string
{
    case Regions = 'regions';
    case BloodCenters = 'blood-centers';
    case Hospitals = 'hospitals';
    case Components = 'components';

    public function model(): string
    {
        return match ($this) {
            self::Regions => Region::class,
            self::BloodCenters => BloodCenter::class,
            self::Hospitals => Hospital::class,
            self::Components => BloodComponent::class,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Regions => 'Wilayah',
            self::BloodCenters => 'Unit Transfusi Darah',
            self::Hospitals => 'Rumah Sakit',
            self::Components => 'Komponen Darah',
        };
    }

    public function isFacility(): bool
    {
        return in_array($this, [self::BloodCenters, self::Hospitals], true);
    }
}
