<?php

namespace Modules\ZoneManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ZoneManagement\Entities\Zone;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use MatanYadaev\EloquentSpatial\Objects\LineString;

class ZoneFactory extends Factory
{
    protected $model = Zone::class;

    public function definition(): array
    {
        $lineString = new LineString([
            new Point(114.07552714163, 22.522899053055),
            new Point(114.14831156546, 22.527973141166),
            new Point(114.23070902639, 22.53051011533),
            new Point(114.33782572561, 22.531778584938),
            new Point(114.35842509085, 22.498794590278),
            new Point(114.38863749319, 22.45818810641),
            new Point(114.4243430596, 22.397256074649),
            new Point(114.40511698538, 22.362970062542),
            new Point(114.39001078421, 22.331216226744),
            new Point(114.36803812796, 22.267686871998),
            new Point(114.35705179983, 22.247351380827),
            new Point(114.33095927053, 22.256248521672),
            new Point(114.33095927053, 22.295643347079),
            new Point(114.31859965139, 22.284207282875),
            new Point(114.31447977835, 22.247351380827),
            new Point(114.30349345022, 22.225741686119),
            new Point(114.28838724905, 22.228284176075),
            new Point(114.27885777168, 22.190686810102),
            new Point(114.26237827949, 22.160165718145),
            new Point(114.16451939912, 22.202930684099),
            new Point(114.15078648896, 22.157150550028),
            new Point(114.07662877412, 22.215980735029),
            new Point(114.05190953584, 22.20580960654),
            new Point(114.03543004365, 22.160030410481),
            new Point(113.97500523896, 22.154942912813),
            new Point(113.92007359834, 22.142223363967),
            new Point(113.82119664521, 22.180378561053),
            new Point(113.76351842256, 22.218523401946),
            new Point(113.81295689912, 22.266825311497),
            new Point(113.85415562959, 22.327814422921),
            new Point(113.89810094209, 22.386237313656),
            new Point(113.89535436006, 22.426864861883),
            new Point(113.93105992646, 22.464942393513),
            new Point(113.98938197501, 22.504896710701),
            new Point(114.02096766837, 22.512508764429),
            new Point(114.05667323477, 22.520120399025),
            new Point(114.07552714163, 22.522899053055),
        ]);

        return [
            'id' => '53505896-2972-4959-ac3d-08b52cd8fbae',
            'name' => 'Hong Kong',
            'coordinates' => new Polygon([$lineString]),
            'is_active' => 1,
        ];
    }
}
