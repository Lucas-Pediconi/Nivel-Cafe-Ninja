<?php

function rank_missao($rank)
{
    if ($rank == 1) {
        return "Rank D";
    } else if ($rank == 2) {
        return "Rank C";
    } else if ($rank == 3) {
        return "Rank B";
    } else if ($rank == 4) {
        return "Rank A";
    } else if ($rank == 5) {
        return "Rank S";
    } else {
        return "Nível inválido";
    }
}

function exibirNinja($ninja) {
    echo "<p><strong>Nome do Ninja:</strong> {$ninja['nome']}</p>";
    echo "<p><strong>Clã do Ninja:</strong> {$ninja['cla']}</p>";
    echo "<p><strong>Nível do Ninja:</strong> {$ninja['nivel']}</p>";
    echo "<p><strong>Rank de Missão:</strong> " . rank_missao($ninja['nivel']) . "</p>";

    echo "<p><strong>Filhos:</strong> " . ($ninja['tem_filhos'] ? "Sim" : "Não") . "</p>";

    echo "<p><strong>Missões Realizadas:</strong></p>";
    echo "<ul>";
    foreach ($ninja['missoes_realizadas'] as $missao) {
        echo "<li>{$missao}</li>";
    }
    echo "</ul><hr><br>";
}
