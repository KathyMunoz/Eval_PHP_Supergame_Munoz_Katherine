<?php
//CONTROLLER DE LA PAGE D'ACCUEIL
session_start();

//RESSOURCE
include './utils/utils.php';
include './Model/PlayersModel.php';
include './View/view_home.php';
include './View/header.php';
include './View/footer.php';

class AccueilController {

    //ATTRIBUTS
    private string $message = '';
    private ModelPlayer $model;
    private Header $header;
    private AccueilView $accueil;
    private Footer $footer;

    //CONSTRUCTEUR
    public function __construct(){
        $this->model = new ModelPlayer(new PDO('mysql:host=localhost;dbname=supergame','root','root',array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)));

        $this->header = new Header();
        $this->accueil = new AccueilView();
        $this->footer = new Footer();
    }

    public function getMessage(): string { return $this->message; }
    public function setMessage(string $message): self { $this->message = $message; return $this; }

    public function getModel(): ModelPlayer { return $this->model; }
    public function setModel(ModelPlayer $model): self { $this->model = $model; return $this; }

    public function getHeader(): Header { return $this->header; }
    public function setHeader(Header $header): self { $this->header = $header; return $this; }

    public function getAccueil(): AccueilView { return $this->accueil; }
    public function setAccueil(AccueilView $accueil): self { $this->accueil = $accueil; return $this; }

    public function getFooter(): Footer { return $this->footer; }
    public function setFooter(Footer $footer): self { $this->footer = $footer; return $this; }


 public function signUp(){
        if(isset($_POST['submit'])){//je verifie que j'ai bien reçu le formulaire
            //Je verifie que les champs soit bien remplis
            if(!empty($_POST['nickname']) && !empty($_POST['email']) && !empty($_POST['password'])){

                //Je verifie le format des données email et score
                if(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
                    if(!empty($_POST['score']) || filter_var($_POST['score'], FILTER_VALIDATE_INT)){
                        $message = "Le score n'est pas un entier numérique";
                    }
                    if(empty($_POST['score']) || filter_var($_POST['score'], FILTER_VALIDATE_INT)){// Je verifie quand tout fonctionne bien: quand le score est vide, ou qu'il est correctement rempli

                    //Nettoyage des données
                    $pseudo = sanitize($_POST['nickname']);
                    $email = sanitize($_POST['email']);
                    $password = sanitize($_POST['password']);
                    $score = sanitize($_POST['score']);

                    //Hasher le mot de passe à enregistrer
                    $password = password_hash($password, PASSWORD_DEFAULT);

                    //Je recupere l'objet 
                        $player = $this->getModel();
                        $player->setPassword($password)
                            ->setPseudo($pseudo)
                            ->setEmail($email);
                           // ->setScore($score);
                        $data = $player->addPlayer();

                        //Vérification des $data
                        if(empty($data)){
                            //$data vide -> signifie que pseudo et email sont dispo
                            $data = $player->getPlayerByMail();
                            //Affichage du message de confirmation
                            $this->setMessage($data['message']);
                        }else{
                            //$data non vide -> signifie que nickname OU email indispo
                            //message d'erreur
                            $this->setMessage('Pseudo ou Email indisponible.');
                        }
                        

                    
                }
                }else{
                    $this->setMessage("Veuillez entrer un email valide");
                }

            }else{
                $this->setMessage("Veuillez remplir tous les champs");
            }
        }
    }
public function displayAccueil() {
    echo $this->header->renderHeader();
    $this->signUp(); // traite le formulaire
    $this->accueil->setMessage($this->getMessage());
    echo $this->accueil->renderAccueil();
    echo $this->footer->renderFooter();
}


}    
$accueil = new AccueilController();
$accueil->displayAccueil();
?>