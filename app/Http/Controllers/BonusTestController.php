<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use InvalidArgumentException;

class BonusTestController extends Controller {
    
    public function calculateRabbat(int $origPrice, int $rabbat): float {

        if($rabbat < 0 || $rabbat > 100) {

            throw new InvalidArgumentException('A kedvezmény értéke nem megfelelő!');
        }

        return $origPrice - ($origPrice * ($rabbat / 100));
    }
}
