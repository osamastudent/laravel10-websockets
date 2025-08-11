<?php
namespace App\Http\Controllers;

use App\Mail\TestMail;
use App\Models\Product;
use App\Jobs\SendEmailJob;
use App\Models\User;
use Carbon\Traits\Timestamp;
use Illuminate\Http\Request;
use App\Jobs\StoreProductJob;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Console\Commands\SendEmailCron;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('products.index', compact('products'));
    }

    // store products
  public function queuesJobsTesting(Request $request)
{
    $users = User::all();

    foreach ($users as $data) {
    dispatch(new SendEmailJob($data));
    }

    dd('Emails queued for dispatch');
}




    // public function store(Request $request)
// {
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'image' => 'nullable|image',
//         'gallery_images' => 'nullable|image',
//     ]);

    //     // Dispatch job (send files & name)
//     StoreProductJob::dispatch(
//         $request->name,
//         $request->file('image'),
//         $request->file('gallery_images')
//     );

    //     return back()->with('success', 'Product is being processed in the background!');
// }


    public function store(Request $request)
    {

        $fileNameSingle = null;
        $file = $request->file('image');
        if ($file) {
            $file = $request->file('image');
            $fileNameSingle = now()->timestamp . '.' . $file->getClientOriginalExtension(); // ✅ FIXED
            $file->move(public_path('uploads'), $fileNameSingle);

        }
        $fields = ['image2', 'image3'];
        $multipleFiles = [];

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                $filesm = $request->file($field);
                $filesNames = now()->timestamp . uniqid() . '.' . $filesm->getClientOriginalExtension();
                $filesm->move(public_path('uploads'), $filesNames);
                $multipleFiles[$field] = $filesNames;
            } else {

                $multipleFiles[$field] = null;
            }
        }

        $multiple = [];

        $files = $request->file('gallery_images');

        if ($files) {
            foreach ($files as $file) {
                $extension = $file->getClientOriginalExtension();
                $fileName = now()->timestamp . '.' . uniqid() . '.' . $extension;
                $file->move(public_path('uploads'), $fileName);
                $multiple[] = $fileName;
            }
        }
        $galleryImages = implode(',', $multiple);

        // Save to database
        $data = Product::create([
            'name' => $request->name,
            'image' => $fileNameSingle,
            'image2' => $multipleFiles['image2'],
            'image3' => $multipleFiles['image3'],
            'gallery_images' => $galleryImages,
        ]);

        return response()->json([
            'success' => true,
            'data' => $data,

        ]);



    }


    public function delete($id)
    {

        $record = Product::findOrFail($id);

        $oldPath = public_path('uploads/' . $record->image);
        if (!empty($record->image)) {
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }


        $fields = ['image2', 'image3'];

        foreach ($fields as $field) {
            if (!empty($record->$field)) {
                $path = public_path('uploads/' . $record->$field);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }



        // Delete multiple gallery images
        $galleryImages = explode(',', $record->gallery_images); // Step 1: explode the image names
        foreach ($galleryImages as $image) {
            $imagePath = public_path('uploads/' . trim($image)); // Step 2: full path to each image
            if (!empty($image)) {
                if (file_exists($imagePath)) {
                    unlink($imagePath); // Step 3: delete if exists
                }
            }
        }


        $record->delete();
        return response()->json([
            'success' => true,
            'message' => 'Record delete sucessfully.',
        ]);
    }


}
