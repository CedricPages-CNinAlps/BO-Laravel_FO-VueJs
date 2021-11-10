<?php

namespace App\Jobs\Medias;

use App\Models\Medias\Items;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ResizeItemLatop implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * The fileName string.
     *
     * @var string
     */
    protected $fileName;

    /**
     * The medias items model.
     *
     * @var \App\Models\Medias\Items
     */
    protected $item;

    /**
     * Create a new job instance.
     * It will resize the image file.
     *
     * @return void
     */
    public function __construct(Items $item, string $fileName)
    {
        $this->item = $item;
        $this->fileName = $fileName;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        setlocale(LC_ALL, config('app.php_locale'));
        setlocale(LC_TIME, config('app.locale'));
        App::setLocale(config('app.locale'));
        Carbon::setLocale(config('app.php_locale'));

        // Mobile
        Storage::disk('medias')
            ->makeDirectory($this->item->uuid . '/laptop');

        Image::make(storage_path('app/medias/' . $this->item->uuid . '/' . $this->fileName))
            ->widen(Items::LAPTOP_SIZE_WIDTH, function ($constraint) {
                $constraint->upsize();
            })
            ->save(storage_path('app/medias/' . $this->item->uuid . '/laptop') . '/' . $this->fileName);
    }

    /**
     * Get the tags that should be assigned to the job.
     *
     * @return array
     */
    public function tags()
    {
        return ['images', 'mediaItem', 'mediaItem:resize', 'mediaItem:resize_laptop', 'mediaItem:' . $this->item->id];
    }
}
