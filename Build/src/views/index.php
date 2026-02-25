<?php

use PocketUtils\Modulink;

Modulink::get('render_html');

?>
<!DOCTYPE html>
<html lang="<?= html_lang() ?>">
  <head>

    <?= html_headbasics() ?>
    <title>:: Pocket-PHP ::</title>

    <style>
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }
      body {
        align-items: center;
        background: #45556C;
        display: flex;
        justify-content: center;
        flex-direction: column;
        height: 100vh;
        width: 100%;
      }
      h1 {
        color: white;
        font: bold 3em system-ui;
        display: block;
        text-align: center;
      }
      i {
        color: #F3F4F6;
        display: block;
        text-align: center;
      }
    </style>

  </head>
  <body>
    
    <h1>:: Pocket-PHP ::</h1>
    <i>Framework de bolsillo liviano y minimalista para php</i>

  </body>
</html>
