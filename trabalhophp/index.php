<?php

abstract class NextOrder{ // NextOrder seria a principal
    private $nome_produto;
    protected float $preco;
    protected float $total = 0;
    protected int $quantidade;
    protected $status = ["Pago","enviado","cancelado","Aberto"];
   
    function __construct(string $nome, float $preco,int $quantidade )
    {
        $this->nome_produto= $nome;
        $this->preco = $preco;
        $this->quantidade = $quantidade;

       
        
    }
        
    abstract public function tipo(): string;

     function cadastrar() // aqui a parte do cadastro com alguns produtos só pra teste 
    {
          $nome = ["Coca-cola R$ 11.99 QTD:30","Agua R$ 9.99 QTD:54","Guarana R$ 10.50 QTD:45"];
        echo implode("<br>",$nome);
        echo"<br>{$this->nome_produto} R$ {$this->preco} QTD:{$this->quantidade} ";
    

    }

    }

    
class produtos extends NextOrder {

    public function tipo(): string {
        return "produtos";



    }

}


    abstract class cliente extends NextOrder{ // classe clientes só pra guardar umas variaveis que vão ser usadas
        protected int $itens;
        protected string $nome_cliente;
        protected int $produtos;

        public function tipo(): string {
        return "Cliente";
    }


}

class cliente_premium extends cliente{ // cliente premium pra pessoa que vai receber o desconto
    private float $valordes;
    private int $valortotal;

        function __construct(string $nome_cliente, int $quantidade , int $itens) // o construct fiz pra funcionar pois antes nao estava funcionando
    {
        $this->nome_cliente = $nome_cliente;
        $this->quantidade = $quantidade;
        $this->itens =$itens;
       
        
    }


    public function tipo(): string {
        return "cliente_premium";
    }
    function descontar()
    {
        if($this->itens == 1 && $this->quantidade <= 30){ // if para separar qual item a pessoa vai querer 
        $this->total = 11 * $this->quantidade;
        $this->valordes = $this->total * (10 / 100) ;
        $this->valortotal = $this->total - $this->valordes;
        echo"<h3>O cliente {$this->nome_cliente}</h3>";
        echo"<h3>Total:R$ {$this->valortotal}</h3>";
         echo"<h3>status:cancelado</h3>";
         
        }

         elseif($this->itens == 2 && $this->quantidade <= 54){// if para separar qual item a pessoa vai querer 
        $this->total = 9.99 * $this->quantidade;
        $this->valordes = $this->total * (10 / 100) ;
        $this->valortotal = $this->total - $this->valordes;
        echo"<h3>O cliente {$this->nome_cliente}</h3>";
        echo"<h3>Total:R$ {$this->valortotal}</h3>";
         echo"<h3>status:Enviado</h3>";
        }

         elseif($this->itens == 3 && $this->quantidade <= 45){// if para separar qual item a pessoa vai querer 
        $this->total = 10.50 * $this->quantidade;
        $this->valordes = $this->total * (10 / 100) ;
        $this->valortotal = $this->total - $this->valordes;
        echo"<h3>O cliente {$this->nome_cliente}</h3>";
        echo"<h3>Total:R$ {$this->valortotal}</h3>";
         echo"<h3>status:Cancelado</h3>";

         }
        }
    }


class cliente_Comum extends cliente{ // cliente comum para a pessoa que vai pagar sem desconto
   

    function __construct(string $nome_cliente, int $quantidade , int $itens ) // tambem nao estava funcionando sem 
    {
        $this->nome_cliente = $nome_cliente;
        $this->quantidade = $quantidade;
        $this->itens =$itens;
     
       
        
    }

        public function tipo(): string {
        return "Cliente comum";
    }


         function pedir(){

            if($this->itens == 1 && $this->quantidade <= 30){// if para separar qual item a pessoa vai querer 
        $this->total = 11 * $this->quantidade;
        echo"<h3> O cliente {$this->nome_cliente}</h3>";
        echo"<h3>Total:R$ {$this->total}</h3>";
        echo"<h3>status:Enviado</h3>";
        
        }

         elseif($this->itens == 2 && $this->quantidade <= 54){// if para separar qual item a pessoa vai querer 
        $this->total = 9.99 * $this->quantidade;
        echo"<h3>O cliente {$this->nome_cliente}</h3>";
        echo"<h3>Total:R$ {$this->total}</h3>";
        echo"<h3>status:Pago</h3>";
        }

         elseif($this->itens == 3 && $this->quantidade <= 45 ){// if para separar qual item a pessoa vai querer 
        $this->total = 10.50 * $this->quantidade;
        echo"<h3> O cliente {$this->nome_cliente}</h3>";
        echo"<h3>Total:R$ {$this->total} <h3>";
        echo"<h3>status:Aberto</h3>";
         }
        
    }
}




$romario = new produtos("Sabor-Java",4.99,35); // teste de cadastro2

$romario->cadastrar();

$cleiton = new cliente_premium("cleiton",21,1); //teste de pedido premium com o item 1 

$cleiton->descontar();

$claudio = new cliente_premium("claudio",24,2);//teste de pedido premium com o item 2

$claudio->descontar();

$claudia = new cliente_premium("Claudia",12,3);//teste de pedido premium com o item 3

$claudia->descontar();

$Claudinho = new cliente_Comum("claudinho",13,1);//teste de pedido premium com o item 3

$Claudinho->pedir();

$Claudinho = new cliente_Comum("claudinho",23,2);//teste de pedido premium com o item 3

$Claudinho->pedir();

$claudineia= new cliente_Comum("claudineia",15,3);//teste de pedido premium com o item 3

$claudineia->pedir();