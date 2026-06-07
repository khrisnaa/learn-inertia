<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get members
        $members = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('roles.name', 'member')
            ->select('users.*')
            ->get();

        if ($members->isEmpty()) {
            return;
        }

        // 2. Get the tours we want to review
        $tours = DB::table('tours')->get()->keyBy('name');

        if ($tours->isEmpty()) {
            return;
        }

        $testimonials = [
            [
                'email' => 'john.doe@example.com',
                'tour_name' => 'Tropical Rainforest Adventure - Gunung Leuser',
                'rating' => 5,
                'comment' => 'Witnessing wild orangutans in the deep Sumatran rainforest was a dream come true! Highly recommend this adventure.',
                'image' => 'gunung-leuser.jpg',
            ],
            [
                'email' => 'jane.smith@example.com',
                'tour_name' => 'Raja Ampat Diving Expedition',
                'rating' => 5,
                'comment' => 'Raja Ampat is a true underwater paradise. The crystal clear waters and marine diversity are absolutely world-class.',
                'image' => 'raja-ampat.jpg',
            ],
            [
                'email' => 'michael.jordan@example.com',
                'tour_name' => 'Desert Adventure - Mount Bromo',
                'rating' => 5,
                'comment' => 'The sunrise over Mount Bromo\'s volcanic landscape is majestic. A must-visit destination in East Java!',
                'image' => 'bromo.jpg',
            ],
            [
                'email' => 'emma.watson@example.com',
                'tour_name' => 'Bali Hidden Beach Retreat',
                'rating' => 5,
                'comment' => 'A perfectly serene escape. Secluded white-sand beaches, beautiful sea caves, and gorgeous Uluwatu sunsets.',
                'image' => 'bali.jpg',
            ],
        ];

        foreach ($testimonials as $item) {
            $user = $members->firstWhere('email', $item['email']);
            $tour = $tours->get($item['tour_name']);

            if (!$user || !$tour) {
                continue;
            }

            // Create completed booking
            $bookingId = Str::uuid();
            DB::table('bookings')->insert([
                'id' => $bookingId,
                'user_id' => $user->id,
                'tour_id' => $tour->id,
                'quantity' => 2,
                'total_price' => $tour->price * 2,
                'status' => 'Completed',
                'booking_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create review
            $reviewId = Str::uuid();
            DB::table('reviews')->insert([
                'id' => $reviewId,
                'user_id' => $user->id,
                'booking_id' => $bookingId,
                'tour_id' => $tour->id,
                'rating' => $item['rating'],
                'comment' => $item['comment'],
                'is_active' => true,
                'is_highlight' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Copy and set review image
            $sourcePath = base_path('../assets/' . $item['image']);
            if (File::exists($sourcePath)) {
                $filename = basename($sourcePath);
                $newPath = 'review-images/' . Str::random(10) . '_' . $filename;
                Storage::disk('public')->put($newPath, File::get($sourcePath));

                DB::table('review_images')->insert([
                    'id' => Str::uuid(),
                    'review_id' => $reviewId,
                    'image_url' => $newPath,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
