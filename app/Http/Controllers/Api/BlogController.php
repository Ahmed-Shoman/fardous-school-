<?php

namespace App\Http\Controllers\Api;

use App\Models\Blog;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;

class BlogController extends Controller
{
    public function blogs()
    {
        $blogs = Blog::latest()->get();
        return ApiResponse::sendResponse(200, 'Fetched successfully', BlogResource::collection($blogs));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->first();

        if ($blog) {
            return ApiResponse::sendResponse(200, 'Success', new BlogResource($blog));
        }

        return ApiResponse::sendResponse(404, 'Blog not found', null);
    }
}
