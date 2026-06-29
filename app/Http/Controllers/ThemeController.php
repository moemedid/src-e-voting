<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThemeController extends Controller
{
    /**
     * Toggle dark/light mode
     */
    public function toggle(Request $request)
    {
        $theme = $request->cookie('theme', 'light');
        
        $newTheme = $theme === 'dark' ? 'light' : 'dark';
        
        return redirect()->back()->cookie('theme', $newTheme, 60 * 24 * 30); // 30 days
    }
}