<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $imageService = new ImageService;

        $data = [
            'images' => [
                $imageService->optimizeImage('img/youth.jpg', width: 800),
                $imageService->optimizeImage('img/5H2A4440.jpg', width: 800),
                $imageService->optimizeImage('img/youth2.jpg', width: 800),
            ],
            'actionWords' => [
                ['text' => 'thrive', 'color' => 'text-sky-500'],
                ['text' => 'succeed', 'color' => 'text-emerald-500'],
                ['text' => 'flourish', 'color' => 'text-amber-500'],
            ],
            'backgroundImage' => $imageService->optimizeImage('img/pattern4.png', null, null, 100),
            'supportCards' => [
                [
                    'title' => 'Community Well Being',
                    'description' => 'We nurture young people in body, mind and spirit.',
                    'image' => $imageService->optimizeImage('img/youth1.jpg', height: 128),
                    'icon' => 'heart',
                    'stat' => '1 in 7',
                    'reason' => 'Young people aged 5 - 19 experiences some form of mental health disorder',
                    'source' => 'UN/WHO',
                    'gradient' => ['#6d016d', '#2b0a2b'],
                ],
                [
                    'title' => 'Meaningful Work',
                    'description' => 'We support worthwhile jobs and sustainable livelihoods',
                    'image' => $imageService->optimizeImage('img/electricity.jpeg', height: 128),
                    'icon' => 'briefcase',
                    'stat' => '264 million',
                    'reason' => 'Young people aged 15 - 24 are not in education, employment or training',
                    'source' => 'UN/ILO',
                    'gradient' => ['#0090c0', '#000b15'],
                ],
                [
                    'title' => 'Zero Substance Abuse',
                    'description' => 'Thriving toward a clean, drug free youth',
                    'image' => $imageService->optimizeImage('img/drugfree.png', height: 128),
                    'icon' => 'shield-check',
                    'stat' => '78 million',
                    'reason' => 'Young people aged 12 - 24 are affected by substance abuse worldwide',
                    'source' => 'UN/ILO',
                    'gradient' => ['#ff0000', '#000000'],
                ],
                [
                    'title' => 'Equality and Justice',
                    'description' => 'We amplify youth voices in the community',
                    'image' => $imageService->optimizeImage('img/justice.jpg', height: 128),
                    'icon' => 'scale',
                    'stat' => '400 million',
                    'reason' => 'Young people face discrimination because of ethnicity and religion',
                    'source' => 'UN/ILO',
                    'gradient' => ['#6aa84f', '#000000'],
                ],
            ],
            'workShopDetails' => [
                'title' => 'Youth Against Substance Abuse Workshop',
                'date' => 'Sat, 20th July 2024',
                'mc_image' => $imageService->optimizeImage('img/linkedIn.webp', null, null, 100),
                'mc_name' => 'John Doe',
                'mc_title' => 'Certified Counselor',
                'mc_company' => 'Helping Hands Org',
            ],
            'stories' => [
                'stories' => [
                    [
                        'id' => 1,
                        'name' => 'Tendai M.',
                        'age' => 19,
                        'location' => 'Harare',
                        'role' => 'Tech Apprentice',
                        'quote' => 'The coding skills changed my life. I now develop apps for local businesses.',
                        'image' => $imageService->optimizeImage('img/tech_story.jpg', width: 400, height: 280),
                        'tags' => ['Technology', 'Entrepreneurship'],
                        'color' => 'linear-gradient(135deg, #8A2BE2, #FF3E9D)',
                        'icon' => 'icon-code',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Rumbidzai C.',
                        'age' => 21,
                        'location' => 'Bulawayo',
                        'role' => 'Community Health Worker',
                        'quote' => "I'm helping fight substance abuse through peer education.",
                        'image' => $imageService->optimizeImage('img/utsanana_story.jpg', width: 400, height: 280),
                        'tags' => ['Health', 'Leadership'],
                        'color' => 'linear-gradient(135deg, #00F5FF, #7BFF7B)',
                        'icon' => 'icon-heart',
                    ],
                    [
                        'id' => 3,
                        'name' => 'Tinashe K.',
                        'age' => 24,
                        'location' => 'Masvingo',
                        'role' => 'Sustainable Farmer',
                        'quote' => 'Agricultural training helped me turn barren land into a thriving farm.',
                        'image' => $imageService->optimizeImage('img/farmer_story.jpg', width: 400, height: 280),
                        'tags' => ['Agriculture', 'Sustainability'],
                        'color' => 'linear-gradient(135deg, #FF3E9D, #7BFF7B)',
                        'icon' => 'icon-leaf',
                    ],
                    [
                        'id' => 4,
                        'name' => 'Anesu M.',
                        'age' => 22,
                        'location' => 'Mutare',
                        'role' => 'Motor Mechanic',
                        'quote' => 'I learned how to fix cars, any type of car, and now I run my own garage.',
                        'image' => $imageService->optimizeImage('img/tech_story.webp', width: 400, height: 280),
                        'tags' => ['Marketing', 'Business'],
                        'color' => 'linear-gradient(135deg, #FF7B7B, #FFD27B)',
                        'icon' => 'icon-chart',
                    ],
                    [
                        'id' => 5,
                        'name' => 'Chiedza T.',
                        'age' => 20,
                        'location' => 'Gweru',
                        'role' => 'Fashion Designer',
                        'quote' => 'The design program helped me launch my own clothing line.',
                        'image' => $imageService->optimizeImage('img/farmer_story.jpg', width: 400, height: 280),
                        'tags' => ['Design', 'Creativity'],
                        'color' => 'linear-gradient(135deg, #7BFF7B, #7B7BFF)',
                        'icon' => 'icon-scissors',
                    ],
                ],
                'backgroundImage' => $imageService->optimizeImage('img/pattern.webp', null, null, 100),
            ],
            'locations' => [
                'locations' => [
                    ['name' => 'South Africa', 'active' => true],
                    ['name' => 'Zambia', 'active' => false],
                    ['name' => 'Zimbabwe', 'active' => false],
                ],
                'backgroundImage' => $imageService->optimizeImage('img/6006701.jpg', null, null, 100),
                'mapImage' => $imageService->optimizeImage('img/locations.png', width: 1600, height: 800),
            ],
            'youthFuture' => [
                'backgroundImage' => $imageService->optimizeImage('img/honeycomb.png', null, null, 100),
                'impactApproachImage' => $imageService->optimizeImage('img/impact-approach.jpg', width: 600, height: 400),
                'stats' => [
                    [
                        'value' => '60%',
                        'label' => "of Africa's Population",
                        'color' => 'from-cyan-500 to-blue-600',
                    ],
                    [
                        'value' => '1B+',
                        'label' => 'Young People in Africa',
                        'color' => 'from-purple-500 to-pink-600',
                    ],
                    [
                        'value' => '75%',
                        'label' => 'Under 35 Years Old',
                        'color' => 'from-green-500 to-emerald-600',
                    ],
                ],
            ],
        ];

        return Inertia::render('Welcome', $data);
    }
}
