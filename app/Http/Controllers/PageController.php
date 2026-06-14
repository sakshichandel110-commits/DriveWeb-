<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'cities' => $this->cities(),
        ]);
    }

    public function rides()
    {
        return view('pages.rides');
    }

    public function technology()
    {
        return view('pages.technology');
    }

    public function safety()
    {
        return view('pages.safety');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function community()
    {
        return view('pages.community');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:160',
            'subject' => 'required|string|max:160',
            'message' => 'required|string|max:4000',
        ]);

        return back()->with('status', 'Thank you, ' . $data['name'] . '. Our team will be in touch shortly.');
    }

    private function cities(): array
    {
        return [
            ['key' => 'london',     'name' => 'London',     'x' => 410, 'y' => 555, 'status' => 'Live',        'fleet' => '1,200+ vehicles', 'eta' => '3 min average pickup', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Our flagship market. Coverage across all 32 boroughs, City of London and Heathrow, Gatwick, Stansted, Luton airports.'],
            ['key' => 'manchester', 'name' => 'Manchester', 'x' => 320, 'y' => 380, 'status' => 'Live',        'fleet' => '480 vehicles',    'eta' => '4 min average pickup', 'image' => 'https://images.unsplash.com/photo-1597423244036-ef5020e83f3c?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Greater Manchester coverage with priority service to MediaCityUK, Spinningfields and Manchester Airport.'],
            ['key' => 'birmingham', 'name' => 'Birmingham', 'x' => 340, 'y' => 470, 'status' => 'Live',        'fleet' => '360 vehicles',    'eta' => '5 min average pickup', 'image' => 'https://images.unsplash.com/photo-1597423244036-ef5020e83f3c?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Serving the Midlands with dedicated city-centre and NEC airport hubs.'],
            ['key' => 'liverpool',  'name' => 'Liverpool',  'x' => 290, 'y' => 395, 'status' => 'Live',        'fleet' => '210 vehicles',    'eta' => '5 min average pickup', 'image' => 'https://images.unsplash.com/photo-1567521464027-f127ff144326?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'City-wide service including the Albert Dock and Liverpool John Lennon Airport.'],
            ['key' => 'leeds',      'name' => 'Leeds',      'x' => 360, 'y' => 365, 'status' => 'Live',        'fleet' => '180 vehicles',    'eta' => '6 min average pickup', 'image' => 'https://images.unsplash.com/photo-1496564203457-11bb12075d90?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'West Yorkshire premier coverage with executive and event-night fleet options.'],
            ['key' => 'bristol',    'name' => 'Bristol',    'x' => 295, 'y' => 540, 'status' => 'Live',        'fleet' => '160 vehicles',    'eta' => '6 min average pickup', 'image' => 'https://images.unsplash.com/photo-1597167228488-d2b95a8c7e36?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Harbourside, Clifton and Bristol Airport, with cross-Severn service into Wales.'],
            ['key' => 'cardiff',    'name' => 'Cardiff',    'x' => 250, 'y' => 545, 'status' => 'Live',        'fleet' => '120 vehicles',    'eta' => '7 min average pickup', 'image' => 'https://images.unsplash.com/photo-1543109740-4bdb38fda756?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Welsh capital coverage including Cardiff Bay, the Principality Stadium and Cardiff Airport.'],
            ['key' => 'edinburgh',  'name' => 'Edinburgh',  'x' => 320, 'y' => 215, 'status' => 'Live',        'fleet' => '220 vehicles',    'eta' => '5 min average pickup', 'image' => 'https://images.unsplash.com/photo-1551867633-194f125bddfa?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Old Town, New Town and full Edinburgh Airport service with event-day surge teams.'],
            ['key' => 'glasgow',    'name' => 'Glasgow',    'x' => 280, 'y' => 215, 'status' => 'Live',        'fleet' => '260 vehicles',    'eta' => '5 min average pickup', 'image' => 'https://images.unsplash.com/photo-1577033435033-1d2bbeebd44f?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Scotland\'s largest UEY market with priority lanes to Glasgow Central and the SEC.'],
            ['key' => 'belfast',    'name' => 'Belfast',    'x' => 175, 'y' => 305, 'status' => 'Expanding', 'fleet' => '90 vehicles',     'eta' => '8 min average pickup', 'image' => 'https://images.unsplash.com/photo-1591291621164-2c6367723315?auto=format&fit=crop&w=1600&q=80', 'blurb' => 'Northern Ireland service launching with full coverage of Belfast city and both airports.'],
        ];
    }
}
