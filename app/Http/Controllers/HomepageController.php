<?php

namespace app\Http\Controllers;

use Illuminate\Http\Request;

class HomepageController extends Controller
{
    /**
     * Display the homepage
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('homepage');
    }

    /**
     * Display lost items page
     *
     * @return \Illuminate\View\View
     */
    public function lostItems()
    {
        // You can add logic here to fetch lost items from database
        return view('lost-items');
    }

    /**
     * Display found items page
     *
     * @return \Illuminate\View\View
     */
    public function foundItems()
    {
        // You can add logic here to fetch found items from database
        return view('found-items');
    }

    /**
     * Display rewards page
     *
     * @return \Illuminate\View\View
     */
    public function rewards()
    {
        return view('rewards');
    }

    /**
     * Display complaints page
     *
     * @return \Illuminate\View\View
     */
    public function complaints()
    {
        return view('complaints');
    }

    /**
     * Display chatbot page
     *
     * @return \Illuminate\View\View
     */
    public function chatbot()
    {
        return view('chatbot');
    }
}