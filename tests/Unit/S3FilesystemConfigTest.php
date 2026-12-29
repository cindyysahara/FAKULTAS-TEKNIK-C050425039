<?php

namespace Tests\Unit;

use Tests\TestCase;

class S3FilesystemConfigTest extends TestCase
{
    private const KEYS = [
        'S3_ACCESS_KEY_ID',
        'S3_SECRET_ACCESS_KEY',
        'S3_DEFAULT_REGION',
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
        'AWS_DEFAULT_REGION',
    ];

    public function test_kredensial_s3_membaca_s3_env_lebih_dulu_daripada_aws_env(): void
    {
        $this->withEnv([
            'S3_ACCESS_KEY_ID' => 's3-key-khusus-vercel',
            'S3_SECRET_ACCESS_KEY' => 's3-secret-khusus-vercel',
            'S3_DEFAULT_REGION' => 'ap-northeast-1',
            'AWS_ACCESS_KEY_ID' => 'aws-key-yang-ditimpa-vercel',
            'AWS_SECRET_ACCESS_KEY' => 'aws-secret-yang-ditimpa-vercel',
            'AWS_DEFAULT_REGION' => 'us-east-1',
        ], function () {
            $s3 = (require config_path('filesystems.php'))['disks']['s3'];

            $this->assertSame('s3-key-khusus-vercel', $s3['key']);
            $this->assertSame('s3-secret-khusus-vercel', $s3['secret']);
            $this->assertSame('ap-northeast-1', $s3['region']);
        });
    }

    public function test_kredensial_s3_fallback_ke_aws_env_saat_s3_env_tidak_diisi(): void
    {
        $this->withEnv([
            'S3_ACCESS_KEY_ID' => null,
            'S3_SECRET_ACCESS_KEY' => null,
            'S3_DEFAULT_REGION' => null,
            'AWS_ACCESS_KEY_ID' => 'aws-key-lokal',
            'AWS_SECRET_ACCESS_KEY' => 'aws-secret-lokal',
            'AWS_DEFAULT_REGION' => 'ap-northeast-1',
        ], function () {
            $s3 = (require config_path('filesystems.php'))['disks']['s3'];

            $this->assertSame('aws-key-lokal', $s3['key']);
            $this->assertSame('aws-secret-lokal', $s3['secret']);
            $this->assertSame('ap-northeast-1', $s3['region']);
        });
    }

    public function test_kredensial_s3_tidak_memakai_aws_env_yang_kosong_string(): void
    {
        $this->withEnv([
            'S3_ACCESS_KEY_ID' => 's3-key-khusus-vercel',
            'S3_SECRET_ACCESS_KEY' => 's3-secret-khusus-vercel',
            'S3_DEFAULT_REGION' => null,
            'AWS_ACCESS_KEY_ID' => '',
            'AWS_SECRET_ACCESS_KEY' => '',
            'AWS_DEFAULT_REGION' => 'ap-northeast-1',
        ], function () {
            $s3 = (require config_path('filesystems.php'))['disks']['s3'];

            $this->assertSame('s3-key-khusus-vercel', $s3['key']);
            $this->assertSame('s3-secret-khusus-vercel', $s3['secret']);
        });
    }

    /**
     * @param array<string, string|null> $values
     */
    private function withEnv(array $values, callable $callback): void
    {
        $original = [];

        foreach (self::KEYS as $key) {
            $original[$key] = [
                'env' => $_ENV[$key] ?? null,
                'server' => $_SERVER[$key] ?? null,
                'getenv' => getenv($key),
            ];
        }

        try {
            foreach ($values as $key => $value) {
                if ($value === null) {
                    unset($_ENV[$key], $_SERVER[$key]);
                    putenv($key);
                } else {
                    $_ENV[$key] = $value;
                    $_SERVER[$key] = $value;
                    putenv("{$key}={$value}");
                }
            }

            $callback();
        } finally {
            foreach ($original as $key => $state) {
                if ($state['env'] !== null) {
                    $_ENV[$key] = $state['env'];
                } else {
                    unset($_ENV[$key]);
                }

                if ($state['server'] !== null) {
                    $_SERVER[$key] = $state['server'];
                } else {
                    unset($_SERVER[$key]);
                }

                if ($state['getenv'] !== false) {
                    putenv("{$key}={$state['getenv']}");
                } else {
                    putenv($key);
                }
            }
        }
    }
}
