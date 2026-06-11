<?php 
    namespace App\Controllers;

    use App\Models\Etudiant;
    use App\Models\Filiere;
    use App\Models\Niveau;
    use CodeIgniter\Model;

    class ImportController extends BaseController {
        protected $etudiant;
        protected $filiere;
        protected $niveau;
        

        public function __construct() {
            $this->etudiant = new Etudiant();
            $this->filiere = new Filiere();
            $this->niveau = new Niveau();
        }
        public function index(): string {
            return view('upload');
        }
        public function upload() {
            //Recuperation fichier
            $file = $this->request->getFile('csv_file');
            //Ouverture fichier
            $handle = fopen($file->getTempName(),'r');
            //Lecture de l'entete
            $headers = fgetcsv($handle, 0, ';');
            //Lecture des lignes
            while (($row = fgetcsv($handle, 0, ';')) !== false) {
                $data = array_combine($headers,$row);
                //Inserer en base
                $this->model->insert($data);
            }
            fclose($handle);
            return redirect()->to("/");
        }
        public function upload_part2() {
            $compte = 1;
            $file = $this->request->getFile('csv_file');
            $handle = fopen($file->getTempName(),'r');
            $headers = fgetcsv($handle, 0, ';');
            while (($row = fgetcsv($handle, 0, ';')) !== false) {
                $data = array_combine($headers,$row);

                //Repartition Niveau
                $niveauCSV = $data["niveau"];
                $existingNiveau = $this->niveau->where('niveau',$niveauCSV)->first();
                if($existingNiveau) {
                    $niveauId = $existingNiveau["id"];
                } else {
                    $niveauData = [
                        "niveau" => $data["niveau"]
                    ];
                    $this->niveau->insert($niveauData);
                    $niveauId = $this->niveau->getInsertId();
                }

                //Repartition Filiere
                $filiereCSV = $data["filiere"];
                $existingFiliere = $this->filiere->where('filiere',$filiereCSV)->first();
                if($existingFiliere) {
                    $filiereId = $existingFiliere["id"];
                } else {
                    $filiereData = [
                        "filiere" => $data["filiere"],
                        "idNiveau" => $niveauId
                    ];
                    $this->filiere->insert($filiereData);
                    $filiereId = $this->filiere->getInsertId();
                }

                //Repartition Etudiant
                $etudiantCSV = $data["matricule"];
                $existingEtudiant = $this->etudiant->where('matricule',$etudiantCSV)->first();
                if($existingEtudiant) {
                    $etudiantId = $existingEtudiant["id"];
                } else {
                    $etudiantData = [
                        "matricule" => $data["matricule"],
                        "nom" => $data["nom"],
                        "prenom" => $data["prenom"],
                        "email" => $data["email"],
                        "idFiliere" => $filiereId
                    ];
                    $this->etudiant->insert($etudiantData);
                }

            }
            fclose($handle);
            return redirect()->to("/");
        }
    }
?>  