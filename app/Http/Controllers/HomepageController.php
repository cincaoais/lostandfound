<?php

namespace app\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\User;

class HomepageController extends Controller
{
    /**
     * Display the homepage
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $itemsRecovered = Item::where('itemType', 'resolved')->count();
        $totalItems = Item::count();
        $successRate = $totalItems > 0 ? round(($itemsRecovered / $totalItems) * 100) : 0;
        $activeUsers = User::count();

        return view('homepage', compact('itemsRecovered', 'successRate', 'activeUsers'));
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