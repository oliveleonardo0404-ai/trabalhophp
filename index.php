<?php

abstract class NextOrder{
    protected $nome;
    protected float $preco;
    protected float $total = 0;
    protected int $quantidade;
    protected string $status;
   
    function __construct(string $nome, float $preco,int $quantidade )
    {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->quantidade = $quantidade;

       
        
    }
        
    abstract public function tipo(): string;

     function cadastrar()
    {
        echo"<h1>Produto:{$this->nome}<br></h1>";
        echo"<h2>Preço:{$this->preco}R$<br></h2>";
        echo"<h2>Quantidade:{$this->quantidade}<br></h2>";

    }

        
    }

    
class produtos extends NextOrder {

    public function tipo(): string {
        return "produtos";



    }

}

class cliente_premium extends cliente{
    private float $valordes;
    private int $valortotal;

        function __construct(string $nome_cliente, int $quantidade , int $itens)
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
        if($this->itens == 1){
        $this->total = 11 * $this->quantidade;
        $this->valordes = $this->total * (10 / 100) ;
        $this->valortotal = $this->total - $this->valordes;
        $this->nome = ["Coca-cola R$11 QTD:30","Agua R$9.99 QTD:54","Guarana R$10.50 QTD:45"];
        echo implode("<br>",$this->nome);
        echo"<br>O cliente {$this->nome_cliente}";
        echo"<br> Total:{$this->valortotal}R$";
        
        }

         elseif($this->itens == 2){
        $this->total = 9.99 * $this->quantidade;
        $this->valordes = $this->total * (10 / 100) ;
        $this->valortotal = $this->total - $this->valordes;
        $this->nome = ["Coca-cola R$11 QTD:30","Agua R$9.99 QTD:54","Guarana R$10.50 QTD:45"];
        echo implode("<br>",$this->nome);
        echo"<br> O cliente {$this->nome_cliente}";
        echo"<br> Total:{$this->valortotal}R$";
        }

         elseif($this->itens == 3){
        $this->total = 10.50 * $this->quantidade;
        $this->valordes = $this->total * (10 / 100) ;
        $this->valortotal = $this->total - $this->valordes;
        $this->nome = ["Coca-cola R$11 QTD:30","Agua R$9.99 QTD:54","Guarana R$10.50 QTD:45"];
        echo implode("<br>",$this->nome);
        echo"<br> O cliente {$this->nome_cliente}<br>";
        echo"<br> Total:{$this->valortotal}R$";
         }
        }
    }

    class cliente extends NextOrder{
        
        protected int $itens;
        protected string $nome_cliente;



        function __construct(string $nome_cliente, int $quantidade , int $itens)
    {
        $this->nome_cliente = $nome_cliente;
        $this->quantidade = $quantidade;
        $this->itens =$itens;
       
        
    }

        public function tipo(): string {
        return "Bebidas";
    }


        function pedir(){

            if($this->itens == 1){
        $this->total = 11 * $this->quantidade;
        $this->nome = ["Coca-cola R$11 QTD:30","Agua R$9.99 QTD:54","Guarana R$10.50 QTD:45"];
        echo implode("<br>",$this->nome);
        echo"<br><br> O cliente {$this->nome_cliente}";
        echo"\n <br>Total:{$this->total}R$";
        
        }

         elseif($this->itens == 2){
        $this->total = 9.99 * $this->quantidade;
        $this->nome = ["Coca-cola R$11 QTD:30","Agua R$9.99 QTD:54","Guarana R$10.50 QTD:45"];
        echo implode("<br>",$this->nome);
        echo"<br> <br> O cliente {$this->nome_cliente}<br>";
        echo"\n<br> Total:{$this->total}R$";
        }

         elseif($this->itens == 3){
        $this->total = 10.50 * $this->quantidade;
        $this->nome = ["Coca-cola R$11 QTD:30","Agua R$9.99 QTD:54","Guarana R$10.50 QTD:45"];
        echo implode("<br>",$this->nome);
        echo"<br> O cliente {$this->nome_cliente}";
        echo"\n<br> Total:{$this->total}R$";
         }
        
    }
}




$carlos = new cliente("carlos",20,1);

$carlos->pedir();

$suco = new produtos("Valle",7.99,43);

$suco->cadastrar();