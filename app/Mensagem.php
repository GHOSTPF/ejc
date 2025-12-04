<?php

namespace App;

use Illuminate\Support\Collection;

final class Mensagem
{
    private array $mensagens = [
        'É preciso amar, amar, amar e depois sofrer, sofrer e sofrer, para depois gozar de uma alegria sem fim - São Pio de Pietrelcina',
        'A Eucaristia é o pão que dá a vida. Ela é a vida no seu próprio centro - Santa Teresinha do Menino Jesus',
        'A caridade é o vínculo da perfeição e o complemento de todas as virtudes - Santo Agostinho',
        'Nós pertencemos a Deus, e Deus nos conduzirá - Santa Joana d\'Arc',
        'Quem canta reza duas vezes - Santo Agostinho',
        'A oração é o melhor meio para adquirir a caridade - São Francisco de Sales',
        'Onde há caridade e sabedoria, não há temor nem ignorância - São Francisco de Assis',
        'No fim da vida, seremos julgados pelo amor - São João da Cruz',
        'Dai-me almas e ficai com o resto - São João Bosco',
        'É no silêncio do coração que Deus fala - Santa Teresa de Calcutá',
        'Não se turbe o vosso coração, nem se intimide - Santa Teresa d\'Ávila',
        'O demônio tem medo das pessoas alegres - São Filipe Néri',
        'O amor de Deus não consiste em sentir grandes coisas, mas em fazer grandes renúncias e em trabalhar por Jesus com humildade e desapego - São Vicente de Paulo',
        'A paciência é a chave da alegria - Santo Tomás de Aquino',
        'A maior prova de amor consiste em dar a vida por aqueles que se ama - São Maximiliano Kolbe',
        'O caminho para o céu não é mais fácil do que era para os primeiros cristãos. É o mesmo. É necessário lutar - São Josemaria Escrivá',
        'A felicidade não está na riqueza nem no prazer, mas na posse de Deus - São Francisco Xavier',
        'O tempo mais bem empregado é o que se gasta a fazer o bem - São Geraldo Majela',
        'Não deixemos de fazer o bem por pouca dificuldade - São João Paulo II',
        'Em todas as coisas, a natureza deve ceder à graça - Santa Catarina de Sena',
        'A oração mental não é outra coisa, para mim, senão uma relação de amizade - Santa Teresa d\'Ávila',
        'A humildade é a verdade - Santo Agostinho',
        'Sem a oração, nada faremos; com ela, tudo podemos - São Pedro Julião Eymard',
        'A santidade consiste em amar muito - Santa Teresinha do Menino Jesus',
        'A fé é como uma luz na escuridão, que nos guia e nos conforta - São Pedro'
    ];

    public static function quotes(): Collection
    {
        return collect((new self())->mensagens);
    }
}
