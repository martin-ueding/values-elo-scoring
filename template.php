<!DOCTYPE html>
<html lang="de" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        .card-choice {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            cursor: pointer;
        }
        .card-choice:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card-body h3 {
            font-size: 1.75rem;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <header class="text-center mb-4">
            <h1><?= htmlspecialchars($title) ?></h1>
        </header>

        <main>
            <?php if (!empty($nextPair)): ?>
            <section class="comparison-section mb-5">
                <div class="row g-4">
                    <?php
                        $item1 = $nextPair[0];
                        $item2 = $nextPair[1];
                    ?>
                    <div class="col-md-6">
                        <a href="?winner=<?= urlencode($item1) ?>&loser=<?= urlencode($item2) ?>" class="text-decoration-none">
                            <div class="card card-body text-center p-5 card-choice">
                                <h3><?= htmlspecialchars($item1) ?></h3>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="?winner=<?= urlencode($item2) ?>&loser=<?= urlencode($item1) ?>" class="text-decoration-none">
                            <div class="card card-body text-center p-5 card-choice">
                                <h3><?= htmlspecialchars($item2) ?></h3>
                            </div>
                        </a>
                    </div>
                </div>
            </section>
            <?php else: ?>
                <div class="alert alert-info">Nicht genügend Werte zum Vergleichen vorhanden.</div>
            <?php endif; ?>

            <section class="explanation-section mb-5">
                <p class="lead text-muted"><?= htmlspecialchars($elo_explanation) ?></p>
            </section>

            <section class="ranking-section">
                <h2 class="mb-3"><?= htmlspecialchars($ranking_title) ?></h2>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th scope="col"><?= htmlspecialchars($table_header_rank) ?></th>
                                <th scope="col"><?= htmlspecialchars($table_header_value) ?></th>
                                <th scope="col"><?= htmlspecialchars($table_header_score) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rank = 1; ?>
                            <?php foreach ($rankedValues as $value => $score): ?>
                            <tr>
                                <td><?= $rank++ ?></td>
                                <td><?= htmlspecialchars($value) ?></td>
                                <td><?= round($score) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            
            <section class="reset-section text-center mt-4">
                <a href="?action=reset" class="btn btn-danger"><?= htmlspecialchars($reset_button_text) ?></a>
            </section>
        </main>

        <footer class="text-center text-muted mt-5">
            <p>&copy; <?= date('Y') ?> Werte-ELO</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
      // JavaScript for automatic dark/light mode detection from Bootstrap documentation
      (() => {
        'use strict'

        const getStoredTheme = () => localStorage.getItem('theme')
        const setStoredTheme = theme => localStorage.setItem('theme', theme)

        const getPreferredTheme = () => {
          const storedTheme = getStoredTheme()
          if (storedTheme) {
            return storedTheme
          }

          return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }

        const setTheme = theme => {
          if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.setAttribute('data-bs-theme', 'dark')
          } else {
            document.documentElement.setAttribute('data-bs-theme', theme)
          }
        }

        setTheme(getPreferredTheme())

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
          const storedTheme = getStoredTheme()
          if (storedTheme !== 'light' && storedTheme !== 'dark') {
            setTheme(getPreferredTheme())
          }
        })
      })()
    </script>
</body>
</html>
