<?php
/**
 * PATCH: Administração no sistema saep_live_multicursos
 * Arquivo: config_cursos_patch.php
 *
 * Use este arquivo para centralizar os cursos e disciplinas disponíveis.
 */

$CURSOS_DISPONIVEIS = [
    'DS'  => 'Desenvolvimento de Sistemas',
    'AUT' => 'Automação Industrial',
    'ADM' => 'Administração'
];

$DISCIPLINAS_ADM = [
    [
        'codigo' => 'TEC0765',
        'nome' => 'Gestão de Pessoas, Liderança e Motivação',
        'carga_horaria' => 80
    ],
    [
        'codigo' => 'TEC0799',
        'nome' => 'Gerenciamento de Projetos',
        'carga_horaria' => 80
    ],
    [
        'codigo' => 'ADM001',
        'nome' => 'Comportamento Organizacional',
        'carga_horaria' => 60
    ],
    [
        'codigo' => 'ADM002',
        'nome' => 'Gestão Estratégica',
        'carga_horaria' => 60
    ],
    [
        'codigo' => 'ADM003',
        'nome' => 'Excel Aplicado à Administração',
        'carga_horaria' => 40
    ]
];

function renderSelectCursos($cursoSelecionado = '') {
    global $CURSOS_DISPONIVEIS;

    foreach ($CURSOS_DISPONIVEIS as $codigo => $nome) {
        $selected = ($codigo === $cursoSelecionado) ? ' selected' : '';

        echo '<option value="' . htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') . '"' . $selected . '>'
            . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8')
            . '</option>' . PHP_EOL;
    }
}

function obterNomeCurso($codigoCurso) {
    global $CURSOS_DISPONIVEIS;

    return $CURSOS_DISPONIVEIS[$codigoCurso] ?? 'Curso não encontrado';
}

function obterDisciplinasAdministracao() {
    global $DISCIPLINAS_ADM;

    return $DISCIPLINAS_ADM;
}
?>
