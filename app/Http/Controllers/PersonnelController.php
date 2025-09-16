<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Grade;
use App\Models\Fonction;
use App\Models\Peloton;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PersonnelExport;

class PersonnelController extends Controller
{
    private const OFFICER_CODES = ['LCL','CEN','CNE','LTN','SLT'];

    /**
     * LISTE + RECHERCHE + TRI + PAGINATION
     */
    public function index(Request $request)
    {
        $search    = trim($request->get('search', ''));
        $sort      = $request->get('sort', 'grade');
        $direction = strtolower($request->get('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Personnel::query()
            ->with(['grade', 'fonction', 'peloton'])
            ->leftJoin('grades', 'grades.id', '=', 'personnels.grade_id')
            ->leftJoin('fonctions', 'fonctions.id', '=', 'personnels.fonction_id')
            ->leftJoin('pelotons', 'pelotons.id', '=', 'personnels.peloton_id')
            ->select('personnels.*')
            ->addSelect(DB::raw("
                CASE
                    WHEN personnels.matricule REGEXP '^[0-9]+$' THEN CAST(personnels.matricule AS UNSIGNED)
                    ELSE 18446744073709551615
                END AS matricule_num
            "));

        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('personnels.nom', 'like', $like)
                  ->orWhere('personnels.prenom', 'like', $like)
                  ->orWhere('personnels.matricule', 'like', $like)
                  ->orWhere('fonctions.libelle', 'like', $like)
                  ->orWhere('pelotons.libelle', 'like', $like)
                  ->orWhere('grades.code', 'like', $like);
            });
        }

        switch ($sort) {
            case 'matricule': $query->orderBy('matricule_num', $direction); break;
            case 'nom': $query->orderBy('personnels.nom', $direction); break;
            case 'prenom': $query->orderBy('personnels.prenom', $direction); break;
            case 'contact': $query->orderBy('personnels.contact', $direction); break;
            case 'fonction': $query->orderBy('fonctions.libelle', $direction); break;
            case 'peloton': $query->orderBy('pelotons.libelle', $direction); break;
            case 'grade':
            default:
                $query->orderBy('grades.ordre', 'asc')->orderBy('matricule_num', 'asc'); break;
        }

        $query->orderBy('personnels.id', 'asc');

        $personnels = $query->paginate(50)->appends([
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ]);

        return view('personnels.index', compact('personnels', 'search', 'sort', 'direction'));
    }

    /**
     * FORMULAIRE CRÉATION
     */
    public function create()
    {
        return view('personnels.create', [
            'grades'    => Grade::orderBy('ordre')->get(),
            'fonctions' => Fonction::orderBy('libelle')->get(),
            'pelotons'  => Peloton::orderBy('libelle')->get(),
        ]);
    }

    /**
     * ENREGISTREMENT
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'grade_id'    => ['required','exists:grades,id'],
            'nom'         => ['required','string','max:100'],
            'prenom'      => ['required','string','max:100'],
            'matricule'   => ['nullable','string','max:50'],
            'fonction_id' => ['required','exists:fonctions,id'],
            'peloton_id'  => ['required','exists:pelotons,id'],
            'contact'     => ['nullable','string','max:50'],
        ]);

        $grade = Grade::find($data['grade_id']);
        if ($grade && in_array($grade->code, self::OFFICER_CODES, true) && empty($data['matricule'])) {
            $data['matricule'] = 'SM';
        }

        Personnel::create($data);

        return redirect()->route('personnels.index')->with('success', 'Personnel ajouté avec succès.');
    }

    /**
     * FORMULAIRE ÉDITION
     */
    public function edit(Personnel $personnel)
    {
        return view('personnels.edit', [
            'personnel' => $personnel->load(['grade','fonction','peloton']),
            'grades'    => Grade::orderBy('ordre')->get(),
            'fonctions' => Fonction::orderBy('libelle')->get(),
            'pelotons'  => Peloton::orderBy('libelle')->get(),
        ]);
    }

    /**
     * MISE À JOUR
     */
    public function update(Request $request, Personnel $personnel)
    {
        $validated = $request->validate([
            'nom'         => ['required','string','max:100'],
            'prenom'      => ['required','string','max:100'],
            'matricule'   => ['nullable','string','max:50'],
            'grade_id'    => ['required','exists:grades,id'],
            'fonction_id' => ['nullable','exists:fonctions,id'],
            'peloton_id'  => ['nullable','exists:pelotons,id'],
            'contact'     => ['nullable','string','max:50'],
        ]);

        $personnel->update($validated);

        return redirect()->route('personnels.show', $personnel->id)
                         ->with('success', '✅ Informations mises à jour avec succès.');
    }

    /**
     * SUPPRESSION
     */
    public function destroy(Personnel $personnel)
    {
        $personnel->delete();
        return redirect()->route('personnels.index')->with('success', 'Personnel supprimé avec succès.');
    }

    /**
     * AFFICHAGE DÉTAILLÉ (show)
     */
    public function show(Personnel $personnel)
    {
        $personnel->load([
            'grade','fonction','peloton','situationMatrimoniale',
            'mutation' => fn($q)=> $q->orderByDesc('date_message_mut'),
            'enfants',
            'contactsUrgence',
            'unites' => fn($q)=> $q->orderByDesc('date_debut')->orderByDesc('id'),
            'stagesFormations' => fn($q)=> $q->orderByDesc('date_debut')->orderByDesc('id'),
            'recompensesDecorations' => fn($q)=> $q->orderByDesc('date')->orderByDesc('id'),
            'punitions' => fn($q)=> $q->orderByDesc('date_punition')->orderByDesc('id'),
            'diplomesMilitaires' => fn($q)=> $q->orderByDesc('date_obtention')->orderByDesc('id'),
            'notations' => fn($q)=> $q->orderByDesc('annee_notation')->orderByDesc('id'),
            'avertissements' => fn($q)=> $q->orderByDesc('date_avertissement')->orderByDesc('id'),
        ]);

        $diplomesMilitairesList = $personnel->diplomesMilitaires;

        return view('personnels.show', compact('personnel','diplomesMilitairesList'));
    }

    /**
     * MODIFIER INFOS PERSONNELLES
     */
    public function editInfosPerso(Personnel $personnel)
    {
        return view('personnels.edit_infos_perso', compact('personnel'));
    }

    /**
     * MODIFIER INFOS PROFESSIONNELLES
     */
    public function editInfosPro(Personnel $personnel)
    {
        return view('personnels.edit_infos_pro', compact('personnel'));
    }

    /**
     * MODIFIER HISTORIQUES
     */
    public function editHistorique(Personnel $personnel)
    {
        return view('personnels.edit_historique', compact('personnel'));
    }

    /**
     * UPLOAD PHOTO
     */
    public function uploadPhoto(Personnel $personnel, Request $request)
    {
        $request->validate(['photo'=>'required|image|max:2048']);
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/personnels', $filename);
            $personnel->photo = $filename;
            $personnel->save();
        }
        return back()->with('success','Photo téléchargée avec succès.');
    }

    /**
     * EXPORT PDF
     */
    public function exportPdf(Request $request)
    {
        $search = trim($request->get('search',''));
        $personnels = Personnel::query()
            ->with(['grade','fonction','peloton'])
            ->leftJoin('grades','grades.id','=','personnels.grade_id')
            ->select('personnels.*')
            ->addSelect(DB::raw("
                CASE
                    WHEN personnels.matricule REGEXP '^[0-9]+$' THEN CAST(personnels.matricule AS UNSIGNED)
                    ELSE 18446744073709551615
                END AS matricule_num
            "))
            ->when($search!=='', fn($q) => $q->where(function($qq) use ($search){
                $like = "%{$search}%";
                $qq->where('personnels.nom','like',$like)
                   ->orWhere('personnels.prenom','like',$like)
                   ->orWhere('personnels.matricule','like',$like)
                   ->orWhere('grades.code','like',$like);
            }))
            ->orderBy('grades.ordre','asc')
            ->orderBy('matricule_num','asc')
            ->orderBy('personnels.id','asc')
            ->get();

        $pdf = Pdf::loadView('exports.etat_nominatif_pdf', compact('personnels'))
                  ->setPaper('A4','landscape');

        return $pdf->download('etat_nominatif_personnel.pdf');
    }

    /**
     * EXPORT EXCEL
     */
    public function exportExcel(Request $request)
    {
        return Excel::download(new PersonnelExport,'etat_nominatif_personnel.xlsx');
    }

    /**
     * VUE D’IMPRESSION
     */
    public function print(Request $request)
    {
        $search = trim($request->get('search',''));
        $personnels = Personnel::query()
            ->with(['grade','fonction','peloton'])
            ->leftJoin('grades','grades.id','=','personnels.grade_id')
            ->select('personnels.*')
            ->addSelect(DB::raw("
                CASE
                    WHEN personnels.matricule REGEXP '^[0-9]+$' THEN CAST(personnels.matricule AS UNSIGNED)
                    ELSE 18446744073709551615
                END AS matricule_num
            "))
            ->when($search!=='', fn($q)=> $q->where(function($qq) use($search){
                $like = "%{$search}%";
                $qq->where('personnels.nom','like',$like)
                   ->orWhere('personnels.prenom','like',$like)
                   ->orWhere('personnels.matricule','like',$like)
                   ->orWhere('grades.code','like',$like);
            }))
            ->orderBy('grades.ordre','asc')
            ->orderBy('matricule_num','asc')
            ->orderBy('personnels.id','asc')
            ->get();

        return view('personnels.print', compact('personnels','search'));
    }
}
