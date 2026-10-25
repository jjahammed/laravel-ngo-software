<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\GeneralSettings;
use Intervention\Image\Facades\Image;

$gs = GeneralSettings::find(1);
$width=1200;$height=630;$barH=150;$imgH=$height-$barH;
$fontFile = base_path('resources/fonts/og-bold.ttf');
$brand = $gs->theme_color ?? '#e63946';
if (!preg_match('/^#?[0-9a-fA-F]{6}$/',(string)$brand)) $brand='#e63946';
$brand='#'.ltrim($brand,'#');
$domain='songbad71.com';

$dir = storage_path('app/social');
$src = $dir.'/_sample_src.jpg';

// মক লোগো (লাতিন, কারণ টেস্ট ফন্টে বাংলা নেই; আসল সাইটে লোগো PNG ইমেজ)
$logo = Image::canvas(320, 84);
$logo->circle(58, 32, 42, function($d)use($brand){$d->background($brand);});
$logo->text('SONGBAD 71', 74, 24, function($f)use($fontFile){$f->file($fontFile);$f->size(32);$f->color('#111111');$f->align('left');$f->valign('top');});
$logo->text('news portal', 76, 56, function($f)use($fontFile,$brand){$f->file($fontFile);$f->size(18);$f->color($brand);$f->align('left');$f->valign('top');});

$canvas = Image::canvas($width,$height,'#ffffff');
$news = Image::make($src)->fit($width,$imgH);
$canvas->insert($news,'top-left',0,0);
$canvas->rectangle(0,$imgH,$width,$imgH+6,function($d)use($brand){$d->background($brand);});

$logoR = Image::make($logo->encode('png'))->resize(360,$barH-50,function($c){$c->aspectRatio();$c->upsize();});
$canvas->insert($logoR,'bottom-right',40,(int)(($barH-$logoR->height())/2));
$canvas->text($domain,55,(int)($imgH+$barH/2),function($f)use($fontFile,$brand){$f->file($fontFile);$f->size(44);$f->color($brand);$f->align('left');$f->valign('middle');});

$out = $dir.'/sample_card.jpg';
$canvas->encode('jpg',90)->save($out);
echo "OK: $out (".filesize($out)." bytes)".PHP_EOL;
