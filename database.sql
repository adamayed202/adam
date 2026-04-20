-- Create Patient table
CREATE TABLE IF NOT EXISTS Patient (
    idpatient INT AUTO_INCREMENT PRIMARY KEY,
    nom_pat VARCHAR(255) NOT NULL,
    prenom_pat VARCHAR(255) NOT NULL,
    sexe CHAR(1) NOT NULL,
    tel_pat VARCHAR(20) NOT NULL,
    email_pat VARCHAR(255) NOT NULL,
    mot_passe_pat VARCHAR(255) NOT NULL,
    date_nais DATE NOT NULL,
    role ENUM('patient', 'medecin') NOT NULL DEFAULT 'patient'
);

-- Create Médecin table
CREATE TABLE IF NOT EXISTS Médecin (
    idmedecin INT AUTO_INCREMENT PRIMARY KEY,
    nom_med VARCHAR(255) NOT NULL,
    email_med VARCHAR(255) NOT NULL,
    mot_passe_med VARCHAR(255) NOT NULL,
    role ENUM('patient', 'medecin') NOT NULL DEFAULT 'medecin'
);

-- Create RDV table
CREATE TABLE IF NOT EXISTS RDV (
    id_rdv INT AUTO_INCREMENT PRIMARY KEY,
    id_pat INT NOT NULL,
    id_med INT NOT NULL,
    date_RDV DATE NOT NULL,
    heure_RDV TIME NOT NULL,
    etat_rdv ENUM('en attente', 'accepte', 'refuse') NOT NULL DEFAULT 'en attente',
    FOREIGN KEY (id_pat) REFERENCES Patient(idpatient),
    FOREIGN KEY (id_med) REFERENCES Médecin(idmedecin)
);


-- Insert script for Médecin table
INSERT INTO Médecin (nom_med, email_med, mot_passe_med, role)
VALUES ('Dr. Adem Ayedi', 'dr.adem@gmail.com', '123456', 'medecin');
