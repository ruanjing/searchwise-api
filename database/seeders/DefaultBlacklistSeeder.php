<?php

namespace Database\Seeders;

use App\Models\DefaultBlacklist;
use Illuminate\Database\Seeder;

class DefaultBlacklistSeeder extends Seeder
{
    public function run(): void
    {
        $domains = [
            ['domain' => 'pinterest.com', 'category' => 'aggregator', 'label' => 'Pinterest'],
            ['domain' => 'pinterest.jp', 'category' => 'aggregator', 'label' => 'Pinterest JP'],
            ['domain' => 'csdn.net', 'category' => 'aggregator', 'label' => 'CSDN'],
            ['domain' => 'zhuanlan.zhihu.com', 'category' => 'paywall', 'label' => '知乎盐选'],
            ['domain' => 'zhihu.com', 'category' => 'paywall', 'label' => '知乎'],
            ['domain' => 'e-how.com', 'category' => 'content_farm', 'label' => 'eHow'],
            ['domain' => 'answers.com', 'category' => 'content_farm', 'label' => 'Answers.com'],
            ['domain' => 'quora.com', 'category' => 'aggregator', 'label' => 'Quora'],
            ['domain' => 'buzzfeed.com', 'category' => 'content_farm', 'label' => 'BuzzFeed'],
            ['domain' => 'wikihow.com', 'category' => 'content_farm', 'label' => 'wikiHow'],
            ['domain' => 'jianshu.com', 'category' => 'content_farm', 'label' => '简书'],
            ['domain' => 'toutiao.com', 'category' => 'content_farm', 'label' => '今日头条'],
        ];

        foreach ($domains as $data) {
            DefaultBlacklist::firstOrCreate(
                ['domain' => $data['domain']],
                $data
            );
        }
    }
}
