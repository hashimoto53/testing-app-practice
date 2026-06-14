<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User; // これが必要です

class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ユーザーが正しく作成されるかテスト（正常系）
     */
    public function test_user_can_be_created(): void
    {
        // 1. Arrange（準備）: ユーザーを1人作成する
        User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);

        // 2. Assert（検証）: データベースに作成したユーザーが存在するか確認
        $this->assertDatabaseHas('users', [
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);
    }
     // ★ここから下が追加された部分★
    /**
     * メールアドレスが重複した時にエラーになるかテスト（異常系）
     */
    public function test_user_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'duplicate@example.com']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        User::factory()->create(['email' => 'duplicate@example.com']);
    }
    // ★ここから上が追加された部分★

}

