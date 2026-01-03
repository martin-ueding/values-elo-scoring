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
            min-height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-choice:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card-body h3 {
            font-size: 1.75rem;
        }
        .form-check-label {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <header class="text-center mb-4">
            <h1><?= htmlspecialchars($title) ?></h1>
        </header>

        <main>
            <?php if ($app_state === 'selection'): ?>
                <section class="selection-section">
                    <p class="lead text-muted text-center mb-4"><?= htmlspecialchars($selection_explanation) ?></p>
                    <form method="POST" action="/">
                        <div class="row">
                        <?php foreach($selectableValues as $value): 
                            $valueId = 'check_' . htmlspecialchars(preg_replace('/[^a-zA-Z0-9]/', '', $value));
                        ?>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check fs-5 my-2">
                                    <input class="form-check-input" type="checkbox" name="values[]" value="<?= htmlspecialchars($value) ?>" id="<?= $valueId ?>">
                                    <label class="form-check-label" for="<?= $valueId ?>">
                                        <?= htmlspecialchars($value) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg"><?= htmlspecialchars($selection_submit_button) ?></button>
                        </div>
                    </form>
                </section>
            <?php else: // app_state is 'comparison' ?>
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
                    <div class="alert alert-success text-center" role="alert">
                        Alle Vergleiche sind abgeschlossen oder es sind nicht genügend Werte für einen Vergleich vorhanden. Unten sehen Sie Ihre finale Rangliste.
                    </div>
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
            <?php endif; ?>
        </main>

        <footer class="text-center text-muted mt-5">
            <p>&copy; <?= date('Y') ?> Werte-ELO</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
      // JavaScript for automatic dark/light mode detection
      (() => {
        'use strict'
        const getStoredTheme = () => localStorage.getItem('theme')
        const getPreferredTheme = () => {
          const storedTheme = getStoredTheme()
          if (storedTheme) return storedTheme
          return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }
        const setTheme = theme => {
          document.documentElement.setAttribute('data-bs-theme', theme)
        }
        setTheme(getPreferredTheme())
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
          if (!getStoredTheme()) {
            setTheme(getPreferredTheme())
          }
        })
      })()
    </script>
</body>
</html>
