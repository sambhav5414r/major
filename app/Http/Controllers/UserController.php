<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\Header;
use App\Models\HeroSection;

class UserController extends Controller
{
    public function home()
    {
        $heros = HeroSection::isActive()->get();

        $footer = $this->getFooter('home');

        return view('user.home', compact('heros', 'footer'));
    }

    public function about()
    {
        $header = $this->getHeader('about-us');

        $footer = $this->getFooter('about-us');


        return view('user.about', compact('header', 'footer'));
    }

    public function products()
    {
        $header = $this->getHeader('products');

        $footer = $this->getFooter('products');

        return view('user.products', compact('header', 'footer'));
    }

    public function gallery()
    {
        $header = $this->getHeader('gallery');

        $footer = $this->getFooter('gallery');

        return view('user.gallery', compact('header', 'footer'));
    }

    public function contact()
    {
        $header = $this->getHeader('contact-us');

        $footer = $this->getFooter('contact-us');

        return view('user.contact', compact('header', 'footer'));
    }

    public function blog()
    {
        $header = $this->getHeader('blog');

        return view('user.blog', compact('header'));
    }

    public function blogDetail($id)
    {
        $blogs = [
            1 => [
                'slug'     => 'advanced-chapati-making-machine',
                'title'    => 'Advanced Chapati Making Machine For Consistent Size & Soft Rotis',
                'image'    => 'Product (3).jpg',
                'email'    => 'hello.vertexenterprise@gmail.com',
                'website'  => 'www.vertexenterprise.com',
                'date'     => '21-Nov-2025',
                'excerpt'  => 'This Advanced Chapati Making Machine makes chapati preparation very simple and fast.',
                'content'  => [
                    'This Advanced Chapati Making Machine makes chapati preparation very simple and fast. Anyone can use it without any special skill. It helps you make soft, round, and same-size chapatis in large quantity every day. This machine saves time, reduces hard manual work, and gives smooth and quick chapati production.',
                    'This machine is perfect for hotels, restaurants, canteens, hostels, mess, catering services, and food industries. Wherever chapatis are required in bulk, this machine is a great help. It keeps the same quality and size of chapatis from morning to night, so customers get the best taste every time.',
                    'The machine is made from strong and long-lasting material. It requires very little maintenance and works with low electricity use, which helps you save money. You can easily set the chapati size and thickness as per your need. It runs smoothly and gives nonstop chapati output, making your kitchen work easier.',
                ],
                'features' => [
                    'Fast Production Capacity - Produces a large number of chapatis quickly to save time and increase output.',
                    'Hygienic & No Hand Touch - Chapatis are made without hand touch, keeping food clean and safe.',
                    'Saves Labour Cost - Reduces the need for many workers, helping you save money on labour.',
                    'Easy to Use - Simple operation anyone can run the machine without special training.',
                    'Low Electricity Use - Consumes less power, helping you reduce running cost.',
                    'Adjustable Size & Thickness - You can set chapati size and thickness as per your requirement.',
                ],
            ],

            2 => [
                'slug'     => 'energy-efficient-dough-ball-cutting-machine',
                'title'    => 'Energy-Efficient Dough Ball Cutting Machine For Fast Output',
                'image'    => 'Product (4).png',
                'email'    => 'hello.vertexenterprise@gmail.com',
                'website'  => 'www.vertexenterprise.com',
                'date'     => '11-Nov-2025',
                'excerpt'  => 'Energy-efficient dough ball cutting machine for fast output.',
                'content'  => [
                    'Detailed description for Dough Ball Cutting Machine...',
                ],
                'features' => [],
            ],
        ];

        $blog = $blogs[$id] ?? abort(404);

        $header = $this->getHeader('blog-detail');

        return view('user.blog-detail', compact('blog', 'header'));
    }

    public function service()
    {
        $header = $this->getHeader('service');

        return view('user.service');
    }

    public function warranty()
    {
        $header = $this->getHeader('warranty');

        return view('user.warranty');
    }

    public function show($id)
    {
        $products = [
            1 => [
                'title' => 'Khakhra Making Machine',
                'image' => 'Product (3).jpg',
            ],
            2 => [
                'title' => 'Khakhra & Bhakhri Making Machine',
                'image' => 'Product (4).png',
            ],
            3 => [
                'title' => 'Roti Making Machine 900 Roti/HR',
                'image' => 'Product (1).jpg',
            ],
            4 => [
                'title' => 'Roti Making Machine 300 Roti/HR',
                'image' => 'Product (2).jpg',
            ],
            5 => [
                'title' => 'Dough Divider Machine',
                'image' => 'Product (5).png',
            ],
            6 => [
                'title' => 'Flour Kneading Machine',
                'image' => 'Product (6).png',
            ],
        ];

        $product = $products[$id] ?? abort(404);

        return view('user.product-detail', compact('product'));
    }

    public function getHeader($slug)
    {
        $header = Header::isActive()->where('slug', $slug)->first();

        return $header;
    }

    public function getFooter($slug)
    {
        $footer = Footer::isActive()->where('slug', $slug)->first();

        return $footer;
    }
}
