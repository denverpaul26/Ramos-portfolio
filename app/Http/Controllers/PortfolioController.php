<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Denver Paul Ramos',

            'title' => 'Assistant Web Developer',

            'email' => 'denverlegend26@gmail.com',

            'phone' => '+639478069316',

            'location' => 'PH, Manila, Malabon',

            'bio' => 'Freshly graduate but have an exceptional skill on problem solving and passionate web developer...',

            'profile_image' => '/image/me.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [[

                            'title' => 'Remembering Kobe Bryant',

                            'description' => 'This page is a dedication for Kobe Bryant legacy in basketball. This shows his achievements, biography, and all of his signature shoes',

                            'image' => '/image/project1.png',

                            'technologies' => ['Laravel', 'Vue.js', 'MySQL'],

                            'demo_url' => 'https://denverpaul26.github.io/kobe/kobe.html',

                            'github_url' => 'https://github.com/denverpaul26/kobe.git'],
                            [

                            'title' => 'Personal Portfolio',

                            'description' => 'This project was my previous portfolio when I’m at my first year on college',

                            'image' => '/image/project2.png',

                            'technologies' => ['JavaScript', 'HTML', 'CSS'],

                            'demo_url' => 'https://denverpaul26.github.io/Personal-Portfolio/',

                            'github_url' => 'https://github.com/denverpaul26/Personal-Portfolio.git']
                                
                            // Add more projects...//
                            ],

            'experience' => [[
                            'position' => 'Assistant Web Developer',
                            'company' => 'D. Web',
                            'period' => '2019 - 2025',
                            'description' => 'I’m a dedicated web developer specializing in Laravel and modern JavaScript frameworks. I enjoy crafting clean, efficient, and user-friendly web applications. With a strong passion for problem-solving and continuous learning, I strive to build impactful solutions that meet client needs and enhance user experience.'

            ],], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

    public function about()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Denver Paul Ramos',

            'title' => 'Assistant Web Developer',

            'email' => 'denverlegend26@gmail.com',

            'phone' => '+639478069316',

            'location' => 'PH, Manila, Malabon',

            'bio' => 'Freshly graduate but have an exceptional skill on problem solving and passionate web developer...',

            'profile_image' => '/image/me.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [[

                            'title' => 'Remembering Kobe Bryant',

                            'description' => 'This page is a dedication for Kobe Bryant legacy in basketball. This shows his achievements, biography, and all of his signature shoes',

                            'image' => '/image/project1.png',

                            'technologies' => ['Laravel', 'Vue.js', 'MySQL'],

                            'demo_url' => 'https://denverpaul26.github.io/kobe/kobe.html',

                            'github_url' => 'https://github.com/denverpaul26/kobe.git'],
                            [

                            'title' => 'Personal Portfolio',

                            'description' => 'This project was my previous portfolio when I’m at my first year on college',

                            'image' => '/image/project2.png',

                            'technologies' => ['JavaScript', 'HTML', 'CSS'],

                            'demo_url' => 'https://denverpaul26.github.io/Personal-Portfolio/',

                            'github_url' => 'https://github.com/denverpaul26/Personal-Portfolio.git']
                                
                            // Add more projects...//
                            ],

            'experience' => [[
                            'position' => 'Assistant Web Developer',
                            'company' => 'D. Web',
                            'period' => '2019 - 2025',
                            'description' => 'I’m a dedicated web developer specializing in Laravel and modern JavaScript frameworks. I enjoy crafting clean, efficient, and user-friendly web applications. With a strong passion for problem-solving and continuous learning, I strive to build impactful solutions that meet client needs and enhance user experience.'

            ],], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.about', compact('portfolio'));

    }

    public function projects()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Denver Paul Ramos',

            'title' => 'Assistant Web Developer',

            'email' => 'denverlegend26@gmail.com',

            'phone' => '+639478069316',

            'location' => 'PH, Manila, Malabon',

            'bio' => 'Freshly graduate but have an exceptional skill on problem solving and passionate web developer...',

            'profile_image' => '/image/me.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [[

                            'title' => 'Remembering Kobe Bryant',

                            'description' => 'This page is a dedication for Kobe Bryant legacy in basketball. This shows his achievements, biography, and all of his signature shoes',

                            'image' => '/image/project1.png',

                            'technologies' => ['Laravel', 'Vue.js', 'MySQL'],

                            'demo_url' => 'https://denverpaul26.github.io/kobe/kobe.html',

                            'github_url' => 'https://github.com/denverpaul26/kobe.git'],
                            [

                            'title' => 'Personal Portfolio',

                            'description' => 'This project was my previous portfolio when I’m at my first year on college',

                            'image' => '/image/project2.png',

                            'technologies' => ['JavaScript', 'HTML', 'CSS'],

                            'demo_url' => 'https://denverpaul26.github.io/Personal-Portfolio/',

                            'github_url' => 'https://github.com/denverpaul26/Personal-Portfolio.git']
                                
                            // Add more projects...//
                            ],

            'experience' => [[
                            'position' => 'Assistant Web Developer',
                            'company' => 'D. Web',
                            'period' => '2019 - 2025',
                            'description' => 'I’m a dedicated web developer specializing in Laravel and modern JavaScript frameworks. I enjoy crafting clean, efficient, and user-friendly web applications. With a strong passion for problem-solving and continuous learning, I strive to build impactful solutions that meet client needs and enhance user experience.'

            ],], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.projects', compact('portfolio'));

    }

    public function contact()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Denver Paul Ramos',

            'title' => 'Assistant Web Developer',

            'email' => 'denverlegend26@gmail.com',

            'phone' => '+639478069316',

            'location' => 'PH, Manila, Malabon',

            'bio' => 'Freshly graduate but have an exceptional skill on problem solving and passionate web developer...',

            'profile_image' => '/image/me.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [[

                            'title' => 'Remembering Kobe Bryant',

                            'description' => 'This page is a dedication for Kobe Bryant legacy in basketball. This shows his achievements, biography, and all of his signature shoes',

                            'image' => '/image/project1.png',

                            'technologies' => ['Laravel', 'Vue.js', 'MySQL'],

                            'demo_url' => 'https://denverpaul26.github.io/kobe/kobe.html',

                            'github_url' => 'https://github.com/denverpaul26/kobe.git'],
                            [

                            'title' => 'Personal Portfolio',

                            'description' => 'This project was my previous portfolio when I’m at my first year on college',

                            'image' => '/image/project2.png',

                            'technologies' => ['JavaScript', 'HTML', 'CSS'],

                            'demo_url' => 'https://denverpaul26.github.io/Personal-Portfolio/',

                            'github_url' => 'https://github.com/denverpaul26/Personal-Portfolio.git']
                                
                            // Add more projects...//
                            ],

            'experience' => [[
                            'position' => 'Assistant Web Developer',
                            'company' => 'D. Web',
                            'period' => '2019 - 2025',
                            'description' => 'I’m a dedicated web developer specializing in Laravel and modern JavaScript frameworks. I enjoy crafting clean, efficient, and user-friendly web applications. With a strong passion for problem-solving and continuous learning, I strive to build impactful solutions that meet client needs and enhance user experience.'

            ],], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.contact', compact('portfolio'));

    }


}