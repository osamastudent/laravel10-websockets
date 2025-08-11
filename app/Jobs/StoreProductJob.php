<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class StoreProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $name;
    protected $image;
    protected $galleryImage;

    public function __construct($name, $image, $galleryImage)
    {
        $this->name = $name;
        $this->image = $image;
        $this->galleryImage = $galleryImage;
    }

    public function handle()
    {
        $imagePath = $this->image ? $this->image->store('products') : null;
        $galleryPath = $this->galleryImage ? $this->galleryImage->store('products/gallery') : null;

        Product::create([
            'name' => $this->name,
            'image' => $imagePath,
            'gallery_images' => $galleryPath,
        ]);
    }
}
