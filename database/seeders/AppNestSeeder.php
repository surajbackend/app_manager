<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManageApps;

class AppNestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apps = [
            [
                'id' => 1, 
                'name' => 'Birthday Remainder', 
                'description' => "The Birthday Reminder App helps you remember your teammates' birthdays. It sends you an email and timesheet notification one day before, so you can get ready to wish them or plan something special.",
                'status' => 0, 
                'icon' => '/images/manageapps/birthdayreminder.png'
            ],
            [
                'id' => 2, 
                'name' => 'Todo App', 
                'description' => "This To-Do app is part of the HRMS system. Every employee can manage their own tasks. It is private, so only the logged-in employee can see and update their to-do list.",
                'status' => 1, 
                'icon' => '/images/manageapps/todo.png'
            ],
            [
                'id' => 3, 
                'name' => 'Event Reminder', 
                'description' => "The Event Reminder App helps you keep track of your upcoming events. You can create your own events, and it will remind you through email and timesheet notifications.",
                'status' => 1, 
                'icon' => '/images/manageapps/eventcalendar.png'
            ],
            [
                'id' => 4, 
                'name' => 'Habit Tracker', 
                'description' => "The Habit Tracker App helps employees stay consistent with their daily work habits.",
                'status' => 1, 
                'icon' => '/images/manageapps/habitTracker.svg'
            ],
            [
                'id' => 5, 
                'name' => 'Expense Tracker', 
                'description' => "The Expense Tracker App helps employees efficiently record, manage, and monitor their daily expenses.",
                'status' => 1, 
                'icon' => '/images/manageapps/Expense-Tracker.png'
            ],
            [
                'id' => 6, 
                'name' => 'Quiz App', 
                'description' => "The Quiz App allows users to participate in daily quizzes, track scores, maintain streaks, and review past performance history.",
                'status' => 1, 
                'icon' => '/images/manageapps/quizz-app-logo.png'
            ],
        ];

        foreach ($apps as $app) {
            ManageApps::updateOrCreate(['id' => $app['id']], $app);
        }
    }
}
