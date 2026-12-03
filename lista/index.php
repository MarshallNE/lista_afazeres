
<!DOCTYPE html>
<html>
    <?php
        require "treino.php";
    ?>

    <head>
     <link rel="stylesheet" href="css/style.css">
</head>
    <body>
        <div class="container">
            <h1>Minha Lista</h1>

            <p>Digite oque você quer adicionar na lista </p>

            <form method="Post">
                <input name="Tarefa">
                <button class="adicionar"> Adicionar </button>

    </form>
          
            <?php
                if(isset($_POST["Tarefa"])){
                    if(!empty($_POST["Tarefa"])){
                        $nome = $_POST["Tarefa"];
                        $tarefa->add_name($nome);
                    }
                }
            ?>
            <?php
                if(isset($_POST["Concluir"])){
                    $feito = $_POST["Concluir"];
                    $tarefa->concluir($feito);
                }
            ?>

            <?php
                if(isset($_POST["Clean"])){
                    $tarefa->clear_list();
                }
            ?>

            <?php
                if(isset($_POST["Excluir"])){
                    $remove = $_POST["Excluir"];
                    $tarefa->remove_tarefa($remove);
                }

            ?>

            <ul>
                <?php $tarefa->show_list(); ?>
            </ul>

                <h3> Limpar Lista </h3>
                <form method="Post">
                    <button class="limp" name="Clean"> Limpar </button>
                </form>

    </div>
</body>


</html>
