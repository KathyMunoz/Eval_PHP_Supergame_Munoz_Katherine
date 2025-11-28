<!-- VIEW DE LA PAGE D'ACCUEIL -->
<!-- FORMULAIRE ENREGISTREMENT NOUVEAU JOUEUR -->
<?php 
class AccueilView{
    //ATTRIBUT  
    private string $message = '';

    //CONSTRUCTEUR
    public function __construct(){}

    //GETTER ET SETTER
    public function getMessage(): string { return $this->message; }
    public function setMessage(string $message): self { $this->message = $message; return $this; }

    //METHOD
    public function renderAccueil(){
        if(!isset($_SESSION['id'])){
            $accueil = "
                <form action='' method='post'>
                            <label for='nickname'></label><input id='nickname' type='text' name='nickname' placeholder='Votre Pseudo'>
                            <label for='email'></label><input id='email' type='email' name='email' placeholder='Votre Email'>
                            <label for='password'></label><input id='password' type='password' name='password' placeholder='Votre Mot de Passe'>
                            <label for='score'></label><input id='score' type='text' name='score' placeholder='Votre Score'>
                            <input type='submit' name='submit' value='Envoyer'>
                </form>
                <p>".$this->getMessage()."</p>";
        }else{
        //SECTION POUR AFFICHER LA LISTE DE JOUEURS AVEC PSEUDO ET SCORE
        $accueil = "
            <h3> {$_SESSION['nickname']} </h3>
            <p> {$_SESSION['email']} </p>
            <p> {$_SESSION['score']} </p>
        ";
        }
        return $accueil;
    }
}
?>