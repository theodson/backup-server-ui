<?php

return [
    'backup_source' => [
        'inline_help' => [
            'fields' => [
                'name' => [
                    'title' => '',
                    'url' => '',
                ],
                'host' => [
                    'title' => '',
                    'url' => '',
                ],
                'ssh_user' => [
                    'title' => '',
                    'url' => '',
                ],
                'ssh_port' => [
                    'title' => '',
                    'url' => '',
                ],
                'ssh_private_key_file' => [
                    'title' => '',
                    'url' => '',
                ],
                'cron_expression' => [
                    'title' => '',
                    'url' => '',
                ],
                'destination_id' => [
                    'title' => '',
                    'url' => '',
                ],
                'pre_backup_commands' => [
                    'title' => '',
                    'url' => 'https://github.com/mooxphp/backup-server-ui/#pre_backup_commands',
                ],
                'post_backup_commands' => [
                    'title' => '',
                    'url' => 'https://moox.org/docs/backup-server-ui/#post_backup_commands',
                ],
                'includes' => [
                    'title' => '',
                    'url' => 'includes',
                ],
                'excludes' => [
                    'title' => '',
                    'url' => '',
                ],
                'cleanup_strategy_class' => [
                    'title' => '',
                    'url' => '',
                ],
                'keep_all_backups_for_days' => [
                    'title' => '',
                    'url' => '',
                ],
                'keep_daily_backups_for_days' => [
                    'title' => '',
                    'url' => '',
                ],
                'keep_weekly_backups_for_weeks' => [
                    'title' => '',
                    'url' => '',
                ],
                'keep_monthly_backups_for_months' => [
                    'title' => '',
                    'url' => '',
                ],
                'keep_yearly_backups_for_years' => [
                    'title' => '',
                    'url' => '',
                ],
                'delete_oldest_backups_when_using_more_megabytes_than' => [
                    'title' => '',
                    'url' => '',
                ],
                'healthy_maximum_backup_age_in_days' => [
                    'title' => '',
                    'url' => 'url',
                ],
                'healthy_maximum_storage_in_mb' => [
                    'title' => '',
                    'url' => '',
                ],
            ],
            'icon' => 'heroicon-c-question-mark-circle',
        ],
    ],

    'source' => [

        //
        // Support default values for Source
        //
        'defaults' => [
            'ssh_port' => env('SOURCE_DEFAULT_SSH_PORT', 22),

            'ssh_user' => env('SOURCE_DEFAULT_SSH_USER', 'vagrant'),

            'cron-expression' => env('SOURCE_DEFAULT_CRON_EXPRESSION', '0 0 */12 * * *'), # every 12 hours

            //
            // expected structure to resolve to ['name'=>'path','name'=>'path']
            //
            'includes' => json_decode(env('SOURCE_DEFAULT_INCLUDES', ''), true),

            //
            // expected structure to resolve to ['name'=>'path','name'=>'path']
            //
            'excludes' => json_decode(env('SOURCE_DEFAULT_EXCLUDES', ''), true),

        ]

    ],

];
