<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Personnel;
use App\Models\Grade;
use App\Models\Fonction;
use App\Models\Peloton;

class PersonnelSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les IDs par code/libellé abrégé
        $gradeIds    = Grade::pluck('id', 'code')->toArray();
        $fonctionIds = Fonction::pluck('id', 'abr')->toArray();
        $pelotonIds  = Peloton::pluck('id', 'abr')->toArray();

        $rows = [
            ['LCL','CDT D\'UNITE',null,'KOUASSI','Jean','10001','070000001'],
            ['CEN','CDT PELOTON','P.1','TRAORÉ','Moussa','10002','070000002'],
            ['CNE','ADJOINT CDT PELOTON','P.1','YAO','Emmanuel','10003','070000003'],
            ['LTN','CHEF SECRETAIRE','P.2','KONÉ','Aminata','10004','070000004'],
            ['SLT','SECRETAIRE','P.2','OUATTARA','Issa','10005','070000005'],
            ['ACM','CHEF STATION RADIO','P.2','N\'GUESSAN','Albert','10006','070000006'],
            ['ADC','OPERATEUR RADIO','P.3','COULIBALY','Fatou','10007','070000007'],
            ['ADJ','CDT PELOTON','P.3','BAKAYOKO','Yacouba','10008','070000008'],
            ['MDC','OPERATEUR RADIO','P.I','KOULIBALY','Mariame','10009','070000009'],
            ['MDL','SECRETAIRE','P.I','SANOGO','Abdoulaye','10010','070000010'],
            ['ESO','ADJOINT CDT PELOTON','P.I','SORO','Amadou','10011','070000011'],
            ['LCL','CDT D\'UNITE',null,'DIOMANDÉ','Kader','10012','070000012'],
            ['CEN','CHEF SECRETAIRE','P.H.R','ZONGO','Bruno','10013','070000013'],
            ['CNE','SECRETAIRE','P.H.R','MENSAH','Kwame','10014','070000014'],
            ['LTN','CDT PELOTON','P.3','ADJÉ','Patrick','10015','070000015'],
            ['SLT','ADJOINT CDT PELOTON','P.1','ASSI','Laurent','10016','070000016'],
            ['ACM','CHEF SCE GENERAL','P.2','KASSI','Nathalie','10017','070000017'],
            ['ADC','SCE GENERAL','P.I','TAHI','Serge','10018','070000018'],
            ['ADJ','CHEF FOYER','P.3','ANZOUAN','Christelle','10019','070000019'],
            ['MDC','FOYER','P.H.R','DOGBO','Jacques','10020','070000020'],
            ['MDL','CHEF SCE CASERNEMENT','P.1','KONE','Michel','10021','070000021'],
            ['ESO','SCE CASERNEMENT','P.1','KOUAKOU','Alain','10022','070000022'],
            ['LCL','CHEF SCE TAM','P.2','TRAORÉ','Fatima','10023','070000023'],
            ['CEN','SCE TAM','P.2','DIAKITE','Seydou','10024','070000024'],
            ['CNE','CHEF SCE AUTO','P.3','N\'DOUR','Rachid','10025','070000025'],
            ['LTN','CHEF SCE TECHNIQUE','P.3','COULIBALY','Awa','10026','070000026'],
            ['SLT','CHEF SOUTE','P.I','TOURE','Mamadi','10027','070000027'],
            ['ACM','SOUTIER','P.I','SANGARE','Ismaël','10028','070000028'],
            ['ADC','CONDUCTEUR','P.H.R','KONE','Hassan','10029','070000029'],
            ['ADJ','INFORMATICIEN','P.H.R','KOUADIO','Claire','10030','070000030'],
        ];

        foreach ($rows as [$gradeCode, $fonctionAbr, $pelotonAbr, $nom, $prenom, $matricule, $contact]) {
            Personnel::create([
                'grade_id'    => $gradeIds[$gradeCode] ?? $gradeIds[array_key_first($gradeIds)],
                'nom'         => $nom,
                'prenom'      => $prenom,
                'matricule'   => $matricule,
                'fonction_id' => $fonctionIds[$fonctionAbr] ?? $fonctionIds[array_key_first($fonctionIds)],
                'peloton_id'  => $pelotonAbr ? ($pelotonIds[$pelotonAbr] ?? null) : null,
                'contact'     => $contact,
            ]);
        }
    }
}
