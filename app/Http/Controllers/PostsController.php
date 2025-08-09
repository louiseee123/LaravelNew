<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;

class PostsController extends Controller
{
     public function getPostsById($id){
        $post = Posts::find($id);
        return response()->json($post);
    }
    public function deletePost($id)
{
    $item = Posts::findOrFail($id);
    $item->delete();

    return response()->json(['message' => 'Deleted successfully.']);
}

    public function getAllPosts(){
$posts = Posts::all();

return response()->json($posts);
    }
    public function updatePost(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'sometimes|string|',
        'content' => 'sometimes|string',
         'author' => 'sometimes|string',
    ]);

    $item = Posts::findOrFail($id);
    $item->update($validated);

    return response()->json(['message' => 'Updated successfully.', 'data'=> $item]);
}
public function createPost(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|',
        'content' => 'required|string',
         'author' => 'required|string',
    ]);

   $createdPost =  Posts::create($validated);

    return response()->json(['message' => 'Created successfully.',
     'data'=> $createdPost
]);
} 
   
}
