# Questões 1 e 2 (teoria)

## 1. Quais são as tags usadas para definição de código PHP? Escreva um exemplo.

O PHP só é executado dentro das tags:

- `<?php` abre o bloco de código
- `?>` fecha o bloco
- `<?= ... ?>` é a forma curta de `<?php echo ... ?>`

Tudo que estiver fora das tags é tratado como HTML normal.

```php
<?php
    $nome = "João";
    echo "Olá, " . $nome . "<br>";
?>

<p>Resultado: <?= 5 + 3 ?></p>
```

## 2. O PHP é executado no navegador assim como o JavaScript? Explique.

Não. O PHP é executado no **servidor**. O JavaScript é executado no **navegador**.

Fluxo do PHP:

1. O navegador pede uma página `.php`.
2. O servidor executa o código PHP.
3. O servidor devolve ao navegador só o resultado, em HTML.
4. O navegador mostra a página. Ele nunca vê o código PHP.

Por isso, para o PHP rodar de novo, é preciso uma nova requisição (enviar o formulário ou recarregar a página). O JavaScript consegue reagir na hora, sem o servidor, porque já está no navegador.
