<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Rating;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $ellington = User::where('email', 'ellington@example.com')->first();
        $mara = User::where('email', 'mara@example.com')->first();

        $boloCenoura = Recipe::create([
            'user_id' => $ellington->id,
            'title' => 'Bolo de Cenoura',
            'description' => 'O bolo de cenoura brasileiro é um clássico afetivo da confeitaria caseira, reconhecido pela sua massa vibrante, úmida e fofinha, quase sempre contrastada por um delicioso chocolate cremoso. É uma receita que evoca memórias de infância e momentos especiais em família.',
            'ingredients' => "Cenouras: 2 a 3 cenouras médias (aprox. 250g a 300g), descascadas e picadas.\nOvos: 3 a 4 ovos inteiros.\nÓleo: 1 xícara (chá) de óleo (soja, girassol ou milho).\nAçúcar: 2 xícaras (chá) de açúcar.\nFarinha de Trigo: 2 a 2 e 1/2 xícaras (chá) de farinha de trigo.\nFermento: 1 colher (sopa) de fermento químico em pó.\nOpcional: 1 pitada de sal.",
            'steps' => "1. Pré-aqueça o forno a 180°C (temperatura média).\n2. Unte e enfarinhe uma forma média (pode ser redonda ou retangular).\n3. No liquidificador, bata as cenouras picadas, os ovos e o óleo até ficar bem liso e homogêneo.\n4. Despeje a mistura em uma tigela grande.\n5. Adicione o açúcar e misture bem.\n6. Peneire a farinha de trigo e adicione aos poucos, mexendo delicadamente com um fouet ou espátula até incorporar (não bata demais para não deixar o bolo pesado).\n7. Adicione o fermento e misture suavemente.\n8. Despeje na forma preparada.\n9. Leve ao forno por aproximadamente 35 a 45 minutos, ou até que ao espetar um palito ele saia limpo.\n10. Deixe esfriar antes de desenformar.\n11. Sirva com cobertura de chocolate ou simplesmente polvilhado com açúcar.",
        ]);

        $feijoada = Recipe::create([
            'user_id' => $ellington->id,
            'title' => 'Feijoada na Pressão',
            'description' => 'A feijoada é um dos pratos mais tradicionais da culinária brasileira. Esta versão na panela de pressão é mais rápida e prática, mantendo todo o sabor e a tradição do prato clássico.',
            'ingredients' => "Feijão preto: 500g (deixe de molho de um dia para o outro).\nLinguiça calabresa: 300g, cortada em rodelas.\nBacon: 200g, cortado em cubos.\nCostela de porco: 300g, cortada em pedaços.\nCebola: 1 unidade grande, picada.\nAlho: 4 dentes, amassados.\nFolhas de louro: 2 unidades.\nSal e pimenta do reino: a gosto.\nÁgua: suficiente para cobrir os ingredientes na panela.",
            'steps' => "1. Deixe o feijão de molho na véspera (pelo menos 12 horas).\n2. Escorra a água do molho e lave o feijão.\n3. Na panela de pressão, refogue o bacon até soltar gordura.\n4. Adicione a linguiça e a costela, deixe dourar.\n5. Adicione a cebola e o alho, refogue até ficarem transparentes.\n6. Adicione o feijão escorrido e cubra com água (cerca de 2 dedos acima do feijão).\n7. Adicione as folhas de louro, sal e pimenta.\n8. Feche a panela de pressão e deixe cozinhar por 30 minutos após pegar pressão.\n9. Desligue o fogo e aguarde a pressão sair naturalmente.\n10. Abra a panela, verifique se o feijão está macio. Se necessário, cozinhe mais um pouco.\n11. Ajuste o tempero se necessário.\n12. Sirva com arroz branco, couve refogada, farofa e laranja fatiada.",
        ]);

        $boloChocolate = Recipe::create([
            'user_id' => $mara->id,
            'title' => 'Bolo de Cenoura',
            'description' => 'Receita tradicional de bolo de cenoura com cobertura de chocolate. Perfeito para o café da tarde ou para celebrar momentos especiais com a família.',
            'ingredients' => "Cenouras médias: 3 unidades.\nOvos: 4 unidades.\nÓleo de soja: 1 xícara.\nAçúcar cristal: 2 xícaras.\nFarinha de trigo: 2 e 1/2 xícaras.\nFermento em pó: 1 colher (sopa) bem cheia.\nSal: 1 pitada.\nPara a cobertura: Leite condensado (1 lata), Chocolate em pó (3 colheres de sopa), Manteiga (1 colher de sopa).",
            'steps' => "1. Pré-aqueça o forno a 180°C.\n2. Unte e enfarinhe uma forma de 20cm de diâmetro.\n3. No liquidificador, coloque as cenouras picadas, os ovos e o óleo. Bata até ficar homogêneo.\n4. Transfira para uma tigela e adicione o açúcar, misturando bem.\n5. Adicione a farinha peneirada aos poucos, mexendo delicadamente.\n6. Por último, adicione o fermento e misture suavemente.\n7. Despeje na forma e leve ao forno por 40 a 50 minutos.\n8. Faça o teste do palito: se sair limpo, está pronto.\n9. Para a cobertura: em uma panela, misture todos os ingredientes e cozinhe em fogo médio até engrossar.\n10. Desenforme o bolo ainda morno e cubra com a cobertura de chocolate.",
        ]);

        $feijoadaMara = Recipe::create([
            'user_id' => $mara->id,
            'title' => 'Feijoada na Pressão',
            'description' => 'Feijoada completa e saborosa feita na panela de pressão. Uma receita prática que mantém todo o sabor da feijoada tradicional brasileira.',
            'ingredients' => "Feijão preto: 500g.\nLinguiça calabresa: 250g.\nLinguiça paio: 200g.\nBacon: 150g.\nCostela de porco: 400g.\nCebola: 1 unidade grande.\nAlho: 5 dentes.\nFolhas de louro: 3 unidades.\nCominho: 1 colher (chá).\nSal: a gosto.\nPimenta do reino: a gosto.",
            'steps' => "1. Deixe o feijão de molho por 12 horas.\n2. Escorra e lave bem o feijão.\n3. Em uma panela de pressão, refogue o bacon até ficar dourado.\n4. Adicione as linguiças cortadas em rodelas e deixe dourar.\n5. Adicione a costela de porco e deixe selar.\n6. Adicione a cebola picada e o alho amassado, refogue até ficarem dourados.\n7. Adicione o feijão escorrido.\n8. Cubra com água (cerca de 3 dedos acima do feijão).\n9. Adicione o louro, cominho, sal e pimenta.\n10. Feche a panela e cozinhe por 35 minutos após pegar pressão.\n11. Deixe a pressão sair naturalmente.\n12. Abra, verifique o ponto e ajuste os temperos.\n13. Sirva quente com acompanhamentos tradicionais.",
        ]);

        Comment::create([
            'recipe_id' => $boloCenoura->id,
            'user_id' => $mara->id,
            'body' => 'Fiz esse bolo e ficou delicioso! A receita é muito fácil de seguir e o resultado foi perfeito. Minha família adorou!',
        ]);

        Comment::create([
            'recipe_id' => $boloCenoura->id,
            'user_id' => $ellington->id,
            'body' => 'Essa é minha receita favorita! Sempre faço para eventos em família.',
        ]);

        Comment::create([
            'recipe_id' => $feijoada->id,
            'user_id' => $mara->id,
            'body' => 'Feijoada perfeita! Ficou muito saborosa e o feijão ficou no ponto certo. Recomendo!',
        ]);

        Comment::create([
            'recipe_id' => $boloChocolate->id,
            'user_id' => $ellington->id,
            'body' => 'Bolo incrível! A cobertura de chocolate ficou perfeita. Vou fazer novamente!',
        ]);

        Comment::create([
            'recipe_id' => $feijoadaMara->id,
            'user_id' => $ellington->id,
            'body' => 'Excelente receita! A feijoada ficou muito gostosa e foi muito mais rápida na pressão.',
        ]);

        Rating::create([
            'recipe_id' => $boloCenoura->id,
            'user_id' => $mara->id,
            'score' => 5,
        ]);

        Rating::create([
            'recipe_id' => $boloCenoura->id,
            'user_id' => $ellington->id,
            'score' => 2,
        ]);

        Rating::create([
            'recipe_id' => $feijoada->id,
            'user_id' => $mara->id,
            'score' => 4,
        ]);

        Rating::create([
            'recipe_id' => $boloChocolate->id,
            'user_id' => $ellington->id,
            'score' => 5,
        ]);

        Rating::create([
            'recipe_id' => $feijoadaMara->id,
            'user_id' => $ellington->id,
            'score' => 2,
        ]);
    }
}
