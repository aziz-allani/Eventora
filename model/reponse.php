<?PHP
	

	class reponse{
		private ?int $idr = null;
		private ?string  $reponseR=null;
        private ?string  $reponse=null;




		
		function __construct( string  $reponseR,string $reponse){
			
            $this->reponseR=$reponseR;
			$this->reponse=$reponse;
		
		}
		
		function getIdr(){
			return $this->idr;
		}
		
		function getReponseR(){
			return $this-> reponseR;
		}
        function getReponse(){
			return $this-> reponse;
		}
		
		function setId(string $idr): void{
			$this->idr=$idr;
		}
		
		
    function setReponseR( string $reponseR):void
    {
        $this-> reponseR= $reponseR;
    }
    function setReponse( string $reponse):void
    {
        $this-> reponse = $reponse;
    }
	
		
	}


?>

	
	

	
	

