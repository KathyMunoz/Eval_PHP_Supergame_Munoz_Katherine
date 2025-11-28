<?php
class Header {

    // ATTRIBUT 
    private string $title = 'Supergame';

    // CONSTRUCTEUR
    public function __construct(){}

    // GETTER ET SETTER
    public function getTitle(): string {
        return $this->title;
    }

    public function setTitle(string $newTitle): Header {
        $this->title = $newTitle;
        return $this;
    }

    // MÉTHODE PRINCIPALE
    public function renderHeader():string{
                    return "<!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>{$this->title}</title>
            </head>
            <body>
                <header>
                    <nav></nav>
                </header>
                <main>";
    }
}

?>
