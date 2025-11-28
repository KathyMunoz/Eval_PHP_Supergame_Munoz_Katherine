<?php

//MODEL POUR LA CLASS MODELPLAYER
class ModelPlayer {
    private ?int $id_user;
    private ?string $pseudo;
    private ?string $email;
    private ?string $password;
    private ?int $score;
    private ?PDO $bdd;


//CONSTRUCTEUR
public function __construct(?PDO $bdd){
        $this->bdd = $bdd;
}

//GETTER ET SETTER
public function getBDD():?PDO{
        return $this->bdd;
}

public function setBDD(?PDO $newBdd):ModelPlayer{
        $this->bdd = $newBdd;
        return $this;
}

public function getIdUser(): ?int { return $this->id_user; }
public function setIdUser(?int $id_user): self { $this->id_user = $id_user; return $this; }

public function getPseudo(): ?string { return $this->pseudo; }
public function setPseudo(?string $pseudo): self { $this->pseudo = $pseudo; return $this; }

public function getEmail(): ?string { return $this->email; }
public function setEmail(?string $email): self { $this->email = $email; return $this; }

public function getPassword(): ?string { return $this->password; }
public function setPassword(?string $password): self { $this->password = $password; return $this; }

public function getScore(): ?int { return $this->score; }
public function setScore(?int $score): self { $this->score = $score; return $this; }

    //METHOD
public function addPlayer():string{//enregistrer un joueur avec son pseudo, son email, son score et son mot de passe en BDD

    try{
            //Vérifier si le Pseudo et l'Email sont disponible. 
            $req = $this->getBDD()->prepare("INSERT INTO players (pseudo, email, score, psswrd) VALUES (?,?,?,?)");

            $pseudo = $this->getPseudo();
            $email = $this->getEmail();
            $score = $this->getScore();
            $password = $this->getPassword();

        //ETAPE 6.3 : Binding de Paramètre -> relier chaque ? de la requête à une valeur
            $req->bindParam(1,$pseudo,PDO::PARAM_STR);
            $req->bindParam(2,$email,PDO::PARAM_STR);
            $req->bindParam(3,$score,PDO::PARAM_INT);
            $req->bindParam(4,$password,PDO::PARAM_STR);

        //Envoyer la requête
            $req->execute();

        // Récupérer la réponse
            $data = $req->fetchAll();

        //Message de confirmation
            $message = "$pseudo a été enregistré avec succès !";

            return ['data' => $data, 'message' => $message];

    }catch(EXCEPTION $error){
                            die($error->getMessage());
    }
        
    
}

    public function getPlayers():array{// récupérer toute la liste des joueurs avec leurs données depuis la BDD

        try{
                        //Prepare
                $req = $this->getBDD()->query("SELECT pseudo, email, score, psswrd FROM players");

                $pseudo = $this->getPseudo();
                $email = $this->getEmail();
                $score = $this->getScore();
                $password = $this->getPassword();
                        //BindParam
                $req->bindParam(1,$pseudo,PDO::PARAM_STR);
                $req->bindParam(2,$email,PDO::PARAM_STR);
                $req->bindParam(3,$score,PDO::PARAM_INT);
                $req->bindParam(4,$password,PDO::PARAM_STR);

                        //Execute
                $req->execute();

                $data = $req->fetchAll();

                return $data;
                var_dump($data);

        }catch(EXCEPTION $error){
                        die($error-getMessage());
        }
    }

    public function getPlayerByMail():array{
        try{
                //Préparation de la requête à envoyer
                
                $req = $this->getBDD()->prepare('SELECT pseudo, email, score, psswrd FROM players  WHERE email = ? LIMIT 1');

               
                $email = $this->getEmail();

                //Binding de Paramètre
                $req->bindParam(1,$email,PDO::PARAM_STR);

                //Exécuter la requête
                $req->execute();

                //Récupérer la réponse de la BDD
                $data = $req->fetch();

                return $data;
        }catch(EXCEPTION $error){
                die($error->getMessage());
            }
    }

    
}    
?>