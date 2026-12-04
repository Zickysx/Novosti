<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Article;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'user'],
            ['name' => 'journalist'],
            ['name' => 'admin'],
        ]);

        $category = Category::create(['name' => 'Технологии']);
        Category::create(['name' => 'Искусственный интеллект']);
        Category::create(['name' => 'Кибербезопасность']);

        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin123!'),
            'role_id' => 3,
        ]);

        $journalist = User::create([
            'name' => 'journalist',
            'email' => 'journalist@example.com',
            'password' => Hash::make('Journal123!'),
            'role_id' => 2,
        ]);

        Article::create([
            'title' => 'Искусственный интеллект меняет повседневную жизнь',
            'content' => 'Искусственный интеллект постепенно становится частью привычных цифровых сервисов. Он помогает искать информацию, переводить тексты, анализировать данные и автоматизировать рутинные задачи. При этом особенно важны безопасность, прозрачность и ответственное использование таких систем.',
            'category_id' => $category->id,
            'user_id' => $journalist->id,
            'is_published' => true,
        ]);
        Article::create([
            'title' => 'Почему важно защищать личные данные',
            'content' => 'Цифровая безопасность начинается с простых привычек: уникальных паролей, многофакторной аутентификации и внимательного отношения к ссылкам. Организации также должны ограничивать доступ к информации и своевременно обновлять программное обеспечение.',
            'category_id' => 3,
            'user_id' => $journalist->id,
            'is_published' => true,
        ]);
    }
}
