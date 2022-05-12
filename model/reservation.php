<?PHP
	

	class reservation{
		private ?string $idproduitres = null;
        private ?string $nomproduitres =null;
		private ?string $imgproduitres =null;
		private ?int $iddate= null;





		
		function __construct( string $idproduitres, string $nomproduitres, string $imgproduitres, int $iddate){
			
			$this->idproduitres=$idproduitres;
            $this->nomproduitres=$nomproduitres;
			$this->imgproduitres=$imgproduitres;
			$this->iddate=$iddate;
			
            

		}
		function getidproduitres(){
			return $this->idproduitres;
		}
		function getnomproduitres(){
			return $this->nomproduitres;
		}
		function getimgproduitres(){
			return $this->imgproduitres;
		}
		function getiddate(){
			return $this->iddate;
		}
		
		function setidproduitres(string $idproduitres): void{
			$this->idproduitres=$idproduitres;
		}
		function setnomproduitres(string $nomproduitres): void{
			$this->type=$nomproduitres;
		}
		function setimgproduitres(string $imgproduitres): void{
			$this->type=$imgproduitres;
		}
		 function setiddate(string $iddate): void
		{
			$this->iddate= $iddate;
		}
			
	}


?>

	
	

	
	

