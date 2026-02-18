<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\API\BaseController as BaseController;

class Postcontroller extends BaseController
{
    public function index()
    {
        $data['post'] = Post::all(); 

        return $this-> sendresponse($data, 'All post Data');
    }

    public function store(Request $request)
    {
        $validateuser = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'required|mimes:png,jpg,jpeg,gif',
            ]
        );

        if ($validateuser->fails()) {

             return $this-> sendError('validation error', $validateuser->errors());
        }

        $img = $request->file('image'); 
        $ext = $img->getClientOriginalExtension(); 
        $imageName = time() . '.' . $ext;
        $img->move(public_path('/uploads'), $imageName);

        $post = Post::create([ 
            'title' => $request->title,
            'description' => $request->description, 
            'image' => $imageName,
        ]);

    
         return $this-> sendresponse($post, 'Post created successfully');
    }

    public function show(string $id)
    {
        $data['post'] = Post::select(
            'id',
            'title',
            'description',
            'image',
        )->where(['id' => $id])->get();

      
         return $this-> sendresponse($data, 'your single post');
    }

    public function update(Request $request, string $id)
    {
        $validateuser = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'required|mimes:png,jpg,jpeg,gif',
            ]
        );

        if ($validateuser->fails()) {
           
              return $this-> sendError('validation error', $validateuser->errors());
            
        }

        $post = Post::where('id', $id)->first(); 

        if ($request->hasFile('image')) {

            $path = public_path('/uploads');

            if ($post->image != '' && $post->image != null) {
                $old_file = $path . $post->image;
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }

            $img = $request->file('image');
            $ext = $img->getClientOriginalExtension(); 
            $imageName = time() . '.' . $ext;
            $img->move(public_path('/uploads'), $imageName);
        } else {
            $imageName = $post->image;
        }

        $post = Post::where(['id' => $id])->update([
            'title' => $request->title,
            'description' => $request->description, 
            'image' => $imageName,
        ]);

         return $this-> sendresponse($post, 'Post updated successfully');
        
    }

    public function destroy(string $id)
    {
        $imagePath = Post::select('image')->where('id', $id)->first(); 

        if ($imagePath && $imagePath->image) {
            $filepath = public_path('/uploads') . $imagePath->image;
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }

        $post = Post::where('id', $id)->delete();

         return $this-> sendresponse($post, 'Your post have been removed');
    }
}
