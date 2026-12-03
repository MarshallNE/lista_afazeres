<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
$lista = [];


class Tarefas{
    public $nome;
    private $status;
    private $lista = [];


    public function __construct(){
        $this->lista = $_SESSION["Minha_Lista"] ?? [];
    }

    // Método para adicionar tarefa do usuário ná lista// 
    public function add_name($nome){
        $nome = trim($nome);
        if ($nome == ""){
            echo "<p> Tarefa Inválida </p> ";
            return ;
        }
        foreach ($this->lista as $item){
            if ($item["Nome"] == $nome){
                echo "<p> Essa tarefa ja está na lista </p>";
                return ; 
            }
         }
        $this->lista [] = ["Nome"=> $nome , "Status"=> false];
        $_SESSION["Minha_Lista"] = $this->lista;
        echo "<p> Tarefa adicionada a lista </p>";

    }
    

    // Método para mostrar a lista// 
    public function show_list(){
        //verificar se lista está vazia = retornar resultado//
        if (empty($this->lista)) {
           echo "<li>Nada na lista</li>";
           return;
        }
        // Percorrer lista e verficar tarefa para diciona-la na lista//
        foreach ($this->lista as $item => $valor){
            if ($valor["Status"] == 1) {
                echo "<li class='feito'>" .  htmlspecialchars($valor["Nome"]) . " - Feito </li>" ;
            }else {
                echo "<li class='pendente'> " .  htmlspecialchars($valor["Nome"])   . "   - Pendente ";
                echo " <form method='Post'> <button name='Concluir' value='".htmlspecialchars($valor["Nome"])."'> Concluir </button> </form>";
                echo " <form method='Post'> <button name='Excluir' value='".htmlspecialchars($valor["Nome"])."'> Excluir </button> </form>";
                echo "</li>";
            }
        }
    }

    // Método usado para Concluir tarefa da lista//
    public function concluir($nome){
            foreach ($this->lista as $item => $valor){
                if ($valor["Nome"] == $nome){
                    if ($valor["Status"] == 0){
                        $this->lista[$item]["Status"] = 1;
                        $_SESSION["Minha_Lista"] = $this->lista;
                        echo "<p> Tarefa concluida </p>";
                        return ;
                    }else{
                        echo "<p>Tarefa ja está concluida </p>";
                        return ; 
                    }    
                }
            }

            echo "<p>Essa Tarefa não está na lista </p> " ;
             
    }



    public function remove_tarefa($nome){
        foreach($this->lista as $item => $valor){
            if ($valor["Nome"] == $nome){
                unset($this->lista[$item]);
                $_SESSION["Minha_Lista"] = $this->lista ;
                echo "<p> Tarefa excluida </p>";
            }
        }

    }

    // Método para limpar a lista//
    public function clear_list(){
        $this->lista = [];
        $_SESSION["Minha_Lista"] = $this->lista;
        echo "<p> Lista Limpa </p>";
    }
}


// Interação do usuário com programa // 
$tarefa = new Tarefas();



?>
