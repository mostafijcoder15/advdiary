<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use DB;


class RolePermissionController extends Controller
{
    public function index(){
        $data['admin_users'] = User::where('user_type',2)->orderBy('id','asc')->get();
        return view('admin.role_permission.user_list',$data);
    }

    public function roleList(){
        $roles_all = Role::orderBy('name','asc')->get();
        $roles =[];
        foreach($roles_all as $role){
             $permissions = [];
             $perms = DB::table('role_has_permissions')
                ->where('role_id',$role->id)
                ->pluck('permission_id')
                ->toArray();

            $permissions = Permission::whereIn('id',$perms)
                ->orderBy('name','asc')
                ->get()
                ->take(8);

            $roles[] =[
                'id'=>$role->id,
                'name'=>$role->name,
                'guard_name'=>$role->guard_name,
                'permissions'=>$permissions
            ];
        }
        $data['roles'] = $roles;

        return view('admin.role_permission.role_list',$data);
    }

    public function roleCreateForm(){
        $permissions = Permission::orderBy('name','ASC')->get();
        $permission_arry = [];
        $permission_key_val = $permissions->where('parent_id',0)->pluck('name','id');
        foreach($permissions as $val){
            $permission_arry[$val->parent_id][] = $val;
        }

        return view('admin.role_permission.role_create_form',compact('permissions','permission_key_val','permission_arry'));
    }

    public function roleEditForm($id){
        $role = Role::find($id);
		$permissions = Permission::orderBy('name','ASC')->get();
		$rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
			->pluck('role_has_permissions.permission_id')->toArray();

		$permission_key_val = $permissions->where('parent_id', 0)->pluck('name', 'id');
		foreach($permissions as $key=>$val){
			$permission_arry[$val->parent_id][] = $val;
		}

        return view('admin.role_permission.role_edit_form',compact('role','permissions','rolePermissions','permission_key_val','permission_arry'));
    }



    public function permissionList(){
        $permissions_all = Permission::where('guard_name', 'web')->orderBy('name','ASC')->get();
        $permissions = [];
        foreach ($permissions_all as $key => $value) {
            $roles = array();
            $roleper=DB::table("role_has_permissions")->where("role_has_permissions.permission_id",$value->id)
            ->pluck('role_has_permissions.role_id')->toArray();
            $roles = Role::whereIn("id",$roleper)->orderBy('name','ASC')->get()->take(7);
            $permissions[]=array(
                'id'=>$value->id,
                'name'=>$value->name,
                'guard_name'=>$value->guard_name,
                'roles' => $roles
            );
        }

        $data['permissions'] = $permissions;
        $data['permissions_all'] = $permissions_all;

        return view('admin.role_permission.permission_list', $data);
    }


    public function roleWisePermission($id){
        //info($req->role_id);
        $rolePermissions= \DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
        ->pluck('role_has_permissions.permission_id')->toArray();

        //return $rolePermissions;

        return response()->json([
            'rolePermissions' => $rolePermissions
        ]);
    }
}
