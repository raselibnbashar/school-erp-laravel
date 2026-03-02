<?php

namespace App\Http\Livewire\Admin\Student\Admission;

use Livewire\Component;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academysession;
use App\Models\academyshift;
use App\Models\barcode;
use App\Models\bloodgroup;
use App\Models\country;
use App\Models\disabilitie;
use App\Models\district;
use App\Models\edu;
use App\Models\pastexamrecord;
use App\Models\profession;
use App\Models\relation;
use App\Models\religion;
use App\Models\studentadmission;
use App\Models\studentsubprofile;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

class Edit extends Component
{
    use WithFileUploads;
    public $orderBy = 'id';
    public $orderAsc = true;
    public $sid;


    public $queryData;
    public $examData;
    // Carbon::now()->year



    // academic variable
    public $new_image;
    public $old_image;


    public $session;
    public $class;
    public $group;
    public $section;
    public $shift;
    public $uniqueid;
    public $admissiondate;



    // personal variable
    public $nameen;
    public $namebn;
    public $dob;
    public $brn;
    public $distbirth;
    public $gender;
    public $religion;
    public $studentnationality;
    public $bloodgroup;
    public $disabilities;
    public $istribal;
    public $isorphan;

    // present address variable
    public $presentvillage;
    public $presentroad;
    public $presentpo;
    public $presentpc;
    public $presentps;
    public $presentdist;

    // permanent address variable
    public $permanentvillage;
    public $permanentroad;
    public $permanentpo;
    public $permanentpc;
    public $permanentps;
    public $permanentdist;

    // parental variable
    public $fathernameen;
    public $fathernamebn;
    public $fathermobile;
    public $fathernid;
    public $fathernationality;
    public $fatheredu;
    public $fatherprofession;
    public $fatherincome;

    public $mothernameen;
    public $mothernamebn;
    public $mothermobile;
    public $mothernid;
    public $mothernationality;
    public $motheredu;
    public $motherprofession;
    public $motherincome;

    // guardian variable
    public $guardianname;
    public $relation;
    public $guardianmobile;
    public $guardiannid;
    public $guardiannationality;
    public $guardianprof;

    public $active = 1;



    public function mount($sid)
    {
        $this->queryData = studentadmission::findorfail($sid);
        $this->examData = pastexamrecord::where('sid', '=', $sid)
                            ->get()->toArray();
        // dd($this->examData);

        $this->sid = $sid;
        $this->old_image = $this->queryData['studentimage'];
        $this->session = $this->queryData['session'];
        $this->class = $this->queryData['class'];
        $this->group = $this->queryData['group'];
        $this->section = $this->queryData['section'];
        $this->shift = $this->queryData['shift'];
        $this->uniqueid = $this->queryData['uniqueid'];
        $this->admissiondate = $this->queryData['admissiondate'];

        $this->nameen = $this->queryData['nameen'];
        $this->namebn = $this->queryData['namebn'];
        $this->dob = $this->queryData['dob'];
        $this->brn = $this->queryData['brn'];
        $this->distbirth = $this->queryData['distbirth'];
        $this->gender = $this->queryData['gender'];
        $this->religion = $this->queryData['religion'];
        $this->studentnationality = $this->queryData['studentnationality'];
        $this->bloodgroup = $this->queryData['bloodgroup'];
        $this->disabilities = $this->queryData['disabilities'];
        $this->istribal = $this->queryData['istribal'];
        $this->isorphan = $this->queryData['isorphan'];

        $this->presentvillage = $this->queryData['presentvillage'];
        $this->presentroad = $this->queryData['presentroad'];
        $this->presentpo = $this->queryData['presentpo'];
        $this->presentpc = $this->queryData['presentpc'];
        $this->presentps = $this->queryData['presentps'];
        $this->presentdist = $this->queryData['presentdist'];
        $this->permanentvillage = $this->queryData['permanentvillage'];
        $this->permanentroad = $this->queryData['permanentroad'];
        $this->permanentpo = $this->queryData['permanentpo'];
        $this->permanentpc = $this->queryData['permanentpc'];
        $this->permanentps = $this->queryData['permanentps'];
        $this->permanentdist = $this->queryData['permanentdist'];

        $this->fathernameen = $this->queryData['fathernameen'];
        $this->fathernamebn = $this->queryData['fathernamebn'];
        $this->fathermobile = $this->queryData['fathermobile'];
        $this->fathernid = $this->queryData['fathernid'];
        $this->fathernationality = $this->queryData['fathernationality'];
        $this->fatheredu = $this->queryData['fatheredu'];
        $this->fatherprofession = $this->queryData['fatherprofession'];
        $this->fatherincome = $this->queryData['fatherincome'];
        $this->mothernameen = $this->queryData['mothernameen'];
        $this->mothernamebn = $this->queryData['mothernamebn'];
        $this->mothermobile = $this->queryData['mothermobile'];
        $this->mothernid = $this->queryData['mothernid'];
        $this->mothernationality = $this->queryData['mothernationality'];
        $this->motheredu = $this->queryData['motheredu'];
        $this->motherprofession = $this->queryData['motherprofession'];
        $this->motherincome = $this->queryData['motherincome'];
        $this->guardianname = $this->queryData['guardianname'];
        $this->relation = $this->queryData['relation'];
        $this->guardianmobile = $this->queryData['guardianmobile'];
        $this->guardiannid = $this->queryData['guardiannid'];
        $this->guardiannationality = $this->queryData['guardiannationality'];
        $this->guardianprof = $this->queryData['guardianprof'];

                                 // dd($this->salaryData);
    }

    // Validation Rules
    protected function rules()
    {
        return [
            'new_image' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg',
                'max:150', 
            ],
            // Add other required rules here if needed
            'nameen' => 'required|string|max:255',
            // ... add more as needed
        ];
    }

    protected $messages = [
        'new_image.max'        => 'Image must be less than or equal to 150 KB.',
        'new_image.dimensions' => 'Image must be exactly 591 × 709 pixels.',
        'new_image.mimes'      => 'Only PNG, JPG, or JPEG images are allowed.',
        'new_image.image'      => 'The file must be a valid image.',
    ];


    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->sid);
        $dataQuery =studentadmission::findOrFail($this->sid);
       

        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('posts', 'public');
        } else {
            $imgfile = $this->old_image;
        }


        $dataQuery->studentimage = $imgfile;
        $dataQuery->session = $this->session;
        $dataQuery->class = $this->class;
        $dataQuery->group = $this->group;
        $dataQuery->section = $this->section;
        $dataQuery->shift = $this->shift;
        $dataQuery->uniqueid = $this->uniqueid;
        $dataQuery->admissiondate = $this->admissiondate;

        $dataQuery->nameen = $this->nameen;
        $dataQuery->namebn = $this->namebn;
        $dataQuery->dob = $this->dob;
        $dataQuery->brn = $this->brn;
        $dataQuery->distbirth = $this->distbirth;
        $dataQuery->gender = $this->gender;
        $dataQuery->religion = $this->religion;
        $dataQuery->studentnationality = $this->studentnationality;
        $dataQuery->bloodgroup = $this->bloodgroup;
        $dataQuery->disabilities = $this->disabilities;
        $dataQuery->istribal = $this->istribal;
        $dataQuery->isorphan = $this->isorphan;

        $dataQuery->presentvillage = $this->presentvillage;
        $dataQuery->presentroad = $this->presentroad;
        $dataQuery->presentpo = $this->presentpo;
        $dataQuery->presentpc = $this->presentpc;
        $dataQuery->presentps = $this->presentps;
        $dataQuery->presentdist = $this->presentdist;
        $dataQuery->permanentvillage = $this->permanentvillage;
        $dataQuery->permanentroad = $this->permanentroad;
        $dataQuery->permanentpo = $this->permanentpo;
        $dataQuery->permanentpc = $this->permanentpc;
        $dataQuery->permanentps = $this->permanentps;
        $dataQuery->permanentdist = $this->permanentdist;

        $dataQuery->fathernameen = $this->fathernameen;
        $dataQuery->fathernamebn = $this->fathernamebn;
        $dataQuery->fathermobile = $this->fathermobile;
        $dataQuery->fathernid = $this->fathernid;
        $dataQuery->fathernationality = $this->fathernationality;
        $dataQuery->fatheredu = $this->fatheredu;
        $dataQuery->fatherprofession = $this->fatherprofession;
        $dataQuery->fatherincome = $this->fatherincome;
        $dataQuery->mothernameen = $this->mothernameen;
        $dataQuery->mothernamebn = $this->mothernamebn;
        $dataQuery->mothermobile = $this->mothermobile;
        $dataQuery->mothernid = $this->mothernid;
        $dataQuery->mothernationality = $this->mothernationality;
        $dataQuery->motheredu = $this->motheredu;
        $dataQuery->motherprofession = $this->motherprofession;
        $dataQuery->motherincome = $this->motherincome;
        $dataQuery->guardianname = $this->guardianname;
        $dataQuery->relation = $this->relation;
        $dataQuery->guardianmobile = $this->guardianmobile;
        $dataQuery->guardiannid = $this->guardiannid;
        $dataQuery->guardiannationality = $this->guardiannationality;
        $dataQuery->guardianprof = $this->guardianprof;


        

        $result = $dataQuery->save();

        if ($result) {
            return redirect()->to('/student-profile-view/'.$this->sid);
        }

    }



    public function render()
    {
        return view('livewire.admin.student.admission.edit',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id','groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id','sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academyshift' => academyshift::select('id','shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'districts' => district::select('id','districten')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'nationalities' => country::select('id','country','nationality','iso')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'religions' => religion::select('id','religionname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'disabilitydata' => disabilitie::select('id','disabilitiestype')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'education' => edu::select('id','education')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'prof' => profession::select('id','profession')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'relations' => relation::select('id','relationship')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'bloodgroups' => bloodgroup::select('id','bloodgroupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ])->layout('layouts.app');
    }
}
