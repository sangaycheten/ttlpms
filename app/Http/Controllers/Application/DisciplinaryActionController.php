<?php
/**
 * Created by PhpStorm.
 * User: dell
 * Date: 2019-01-01
 * Time: 12:58 PM
 */

namespace App\Http\Controllers\Application;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; //DB (query builder)
use Illuminate\Support\Facades\Auth;
use App\Models\DisciplinaryAction;

use App\Http\Controllers\Controller;

class DisciplinaryActionController extends Controller
{
    public function getIndex(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $disciplinaryactions = DB::select("select Id, Name, case when coalesce(Status,0) = 1 then 'Active' else 'Inactive' end as Status from mas_disciplinary_action order by Status,Name");
        return view('application.disciplinaryactionindex', ['disciplinaryactions' => $disciplinaryactions]);
    }

    public function getForm($id = null): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $disciplinaryactions = [new DisciplinaryAction()];
        $update = false;
        if ($id) {
            $update = true;
            $disciplinaryactions = DisciplinaryAction::find($id);
            if (!$disciplinaryactions) {
                abort(404);
            }
        }
        
        return view('application.disciplinaryactionform')->with('disciplinaryactions', $disciplinaryactions)->with('update', $update);
    }

    public function postSave(Request $request): \Illuminate\Routing\Redirector|\Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        //FORM VALIDATION
        $this->validate(
            $request,
            [
                'Name' => 'required',
            ],
            [
                'Name.required' => 'Please type a Disciplinary Action Name'
            ]
        );
        //END
        $inputs = $request->input();
        $save = false;
        DB::beginTransaction();
        try {
            if ($inputs['Id']) {
                $id = $inputs['Id'];
                $inputs['EditedBy'] = Auth::id();
                $inputs['updated_at'] = date('Y-m-d H:i:s');
                $object = DisciplinaryAction::find($inputs['Id']);
                $object->fill($inputs);
                $changes = $object->getDirty();
                if (!(count($changes) == 2 && array_key_exists('updated_at', $changes) && array_key_exists('EditedBy', $changes)) && !(count($changes) == 1 && array_key_exists('updated_at', $changes))) {
                    unset($changes['EditedBy']);
                    unset($changes['updated_at']);
                    $changes['Id'] = $id;
                    $recordJson = json_encode([$changes]);
                    DB::insert("insert into sys_databasechangehistory (Id, TableName, EmployeeId, Deleted, Changes) VALUES (UUID(),?,?,?,?)", ['mas_disciplinary_action', Auth::id(), 0, $recordJson]);
                }
                $object->update();
            } else {
                $saveAudit = true;
                $inputs['CreatedBy'] = Auth::id();
                unset($inputs['Id']);
                $save = true;
                $savedRecord = DisciplinaryAction::create($inputs);
                $id = $savedRecord->Id;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $this->saveError($e, false);
            return back()->with('errormessage', $e->getMessage());
        }
        DB::commit();
        if (isset($saveAudit) && $saveAudit) {
            $this->saveAuditTrail('mas_disciplinary_action', $id);
        }

        return redirect('disciplinaryactionindex')->with('successmessage', 'Record has been ' . ($save ? 'saved' : 'updated') . '!');
    }

    public function getDelete($id): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->saveAuditTrail('mas_disciplinary_action', $id, 1);
            DisciplinaryAction::where('Id', $id)->delete();
        } catch (\Exception $e) {
            $this->saveError($e, false);
            return back()->with('errormessage', "Disciplinary Action could not be deleted because there are other records related to this disciplinary action.");
        }
        return back()->with('successmessage', 'Record has been deleted successfully');
    }
    
}