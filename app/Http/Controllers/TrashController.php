<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Users;

class TrashController extends Controller
{
    public function index()
    {
        $users = Users::onlyTrashed()->latest('deleted_at')->get();
        $blogs = Blog::onlyTrashed()->with('user')->latest('deleted_at')->get();

        return view('trash', compact('users', 'blogs'));
    }

    public function restoreUser($id)
    {
        Users::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'User restored');
    }

    public function forceDeleteUser($id)
    {
        Users::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'User permanently deleted');
    }

    public function restoreBlog($id)
    {
        Blog::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Blog restored');
    }

    public function forceDeleteBlog($id)
    {
        Blog::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Blog permanently deleted');
    }
}