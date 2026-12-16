<?php

use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;

// function dDate($date=NULL, $format='d M Y', $default='N/A'){

// 	if(empty($format)) $format='d M Y';

// 	if(empty($date)) return $default;
// 	return date($format, strtotime($date));

// }

function fDate($date, $format='d-m-Y'){
	if(empty($date)) return '';
	return \Carbon\Carbon::parse($date)->format($format);
}


function cn($object, $string, $if_false="N/A"){

    $properties=explode('.', $string);

    foreach($properties as $property){

        if(empty($object->$property)) return $if_false;
        else{
            $object=$object->$property;
        }

    }

    if(empty($object)) return $if_false;
    return $object;

}


function active($url, $active_class="active"){

	$current_url=url()->current();

	if(is_string($url) && $current_url==$url){

		return $active_class;

	}elseif(is_array($url) && in_array($current_url, $url)){

		return $active_class;

	}

}


function upload_media(\Illuminate\Http\UploadedFile $file, $args=[], ?string $folder_path = null){

    if(empty($folder_path)) $folder_path='media';
        else $folder_path=trim($folder_path, '/');

	$attr=[
		'model'=>NULL,
		'model_id'=>NULL,
        'folder_path'=>$folder_path
	];

	$attr=array_merge($attr, $args);
	$media=\App\Models\Media::create($attr);
	$media->original_name=$file->getClientOriginalName();
	$media->extension=$file->getClientOriginalExtension();
	$media->type=$file->getMimeType();
	$media->size=$file->getSize();

	do{
    	$filename=uniqid($media->id).'.'.$media->extension;
	}while(\Storage::disk('media')->exists($folder_path.'/'.$filename));


	$media->file=$filename;
	$media->save();

	$file->storeAs(NULL, $media->file, 'media');

	//\Storage::disk('media')->put($media->file, $file->getRealPath());

	return $media;

}

function delete_media($id_or_file){

	$media=NULL;

	if(is_int($id_or_file)){

		$media=\App\Models\Media::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$media=\App\Models\Media::Where('file', $id_or_file)->first();

	}

	if(empty($media)) return FALSE;

	if(\Storage::disk('media')->exists($media->file)){

		\Storage::disk('media')->delete($media->file);

	}

	if($media->delete()) return TRUE;
	return FALSE;

}

function media_url($id_or_file){

	$media=NULL;

	if(is_int($id_or_file)){

		$media=\App\Models\Media::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$media=\App\Models\Media::Where('file', $id_or_file)->first();

	}

	if(empty($media)) return FALSE;
	// return asset("media/{$media->file}");
	return \Storage::disk('media')->url($media->file);

}

function download_media($media_id, ?string $suffix = null)
{

    $media = \App\Models\Media::find($media_id);

    if (empty($media)) {
        return abort(404, 'Media not found.');
    }

    if (!\Storage::disk('media')->exists($media->file)) {
        abort(404, 'File not found.');
    }

    $mimeType = \Storage::disk('media')->mimeType($media->file);

    $newFilename=$media->file;

    // if($suffix){
    //     $newFilename.='_'.Str::slug($suffix, '_').'.'.$media->extension;
    // }else $newFilename.='.'.$media->extension;

    $headers = [
        'Content-Type' => $mimeType ?? 'application/octet-stream',
    ];


    return \Storage::disk('media')->download($media->file, $newFilename, $headers);
}

function get_media_data($media_id, ?string $suffix = null)
{
    $media = \App\Models\Media::find($media_id);

    if (!$media || !Storage::disk('media')->exists($media->file)) {
        return null;
    }

    $url = Storage::disk('media')->url($media->file);

    $filename = $suffix
        ? pathinfo($media->file, PATHINFO_FILENAME) . '_' . Str::slug($suffix, '_') . '.' . $media->extension
        : basename($media->file);

    return [
        'url'       => $url,
        'filename'  => $filename,
        'mime_type' => Storage::disk('media')->mimeType($media->file),
        'size'      => Storage::disk('media')->size($media->file),
    ];
}

function no_img($url='img/placeholder.png'){
	return asset($url);
}

if (!function_exists('tmp_media_file')) {
    function tmp_media_file($media_id, $default_url = 'no_img') {
        $media = null; // Initialize $media to avoid undefined variable error

        if (is_int($media_id)) {
            $media = \App\Models\Media::find($media_id);
        }

        if (!$media instanceof \App\Models\Media) {
            return ($default_url == 'no_img') ? no_img() : $default_url;
        }

        $file_exists = \Storage::disk('tmp_media_file')->exists($media->file);

        if (empty($file_exists)) {
            $media_file_exists = \Storage::disk('media')->exists($media->file);

            if ($media_file_exists) {
                $content = \Storage::disk('media')->get($media->file);
                \Storage::disk('tmp_media_file')->put($media->file, $content);
            } else {
                return ($default_url == 'no_img') ? no_img() : $default_url;
            }
        }

        return \Storage::disk('tmp_media_file')->url($media->file);
    }
}


if(!function_exists('invoice_no_generate')){

    function invoice_no_generate(){
        $year = date('Y');
        $prefix = 'WS' . $year;

        // Get the last invoice number from the database
        $lastInvoice = \DB::table('payments') // Change 'invoices' to your actual table
            ->where('invoice_no', 'like', $prefix . '%')
            ->orderBy('invoice_no', 'desc')
            ->value('invoice_no');

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $invoiceNo = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        return $invoiceNo;

    }
}

if(!function_exists('admin_has_permission')){

    function admin_has_permission($permission_name){

       $user = Auth::user();

        $permission=\DB::table('permissions')->where([
            'name'=>$permission_name,
            'guard_name'=>'web'
        ])->first();

        if(empty($permission)) return FALSE;

        $admin_permission_exists=\DB::table('model_has_permissions')->where([
            'permission_id'=> $permission->id,
            'model_id'      =>$user->id,
            'model_type'=>'App\Models\User'
        ])->exists();

        if($admin_permission_exists) return TRUE;
        else return FALSE;

    }

}

if (!function_exists('admin_permissions_list')) {
    function admin_permissions_list($user) {
        return \DB::table('model_has_permissions')
            ->join('permissions', 'permissions.id', '=', 'model_has_permissions.permission_id')
            ->where('model_id', $user->id)
            ->where('model_type', 'App\Models\User')
            ->pluck('permissions.name')
            ->toArray();
    }
}

if (!function_exists('crud_log')) {
    function crud_log($user_id, $description, $device_check, $case_id = NULL)
    {
        $agent = new Agent();

        $dName = $agent->device(); // Device Name (iPhone, Samsung, etc.)
        $dPlatform   = $agent->platform(); // OS (Android, iOS)

        return \App\Models\CrudLog::create([
            'user_id' => $user_id,
            'description'   => $description,
            'device_check'  => $device_check,
            'case_id'       => $case_id,
            'sent_at'       => \Carbon\Carbon::now(),
            'device_name'   => $dName,
            'device_platform' => $dPlatform,
            'device_ip'         => request()->ip(),
        ]);
    }
}

if (!function_exists('app_crud_log')) {
    function app_crud_log($user_id, $description, $device_check, $device_name, $device_platform, $device_ip, $case_id = NULL)
    {
        return \App\Models\CrudLog::create([
            'user_id' => $user_id,
            'description'   => $description,
            'device_check'  => $device_check,
            'device_name'   => $device_name,
            'device_platform' => $device_platform,
            'device_ip'      => $device_ip,
            'case_id'       => $case_id,
            'sent_at'       => \Carbon\Carbon::now(),

        ]);
    }
}

if (!function_exists('login_log')) {
    function login_log($user_id, $device_check, $token = null)
    {
        return \App\Models\LoginLog::create([
            'user_id'     => $user_id,
            'device_check'=> $device_check,
            'session_id'  => $token,
            'login_at'    => now(),
            'logout_at'   => null,
        ]);
    }
}


// if(!function_exists('tmp_media_file')){

// 	function tmp_media_file($media_id, $default_url='no_img'){

// 			if(is_int($media_id)){
// 				$media=\App\Models\Media::find($media_id);
// 			}

// 			if(!$media instanceof \App\Models\Media){
// 				return NULL;
// 			}

// 		 $file_exists = \Storage::disk('tmp_media_file')->exists($media->file);

// 		 if(empty($file_exists)){

// 			 $media_file_exists=\Storage::disk('media')->exists($media->file);

// 			 if($media_file_exists){
// 				 $content = \Storage::disk('media')->get($media->file);
// 				 \Storage::disk('tmp_media_file')->put($media->file, $content);
// 			 }else{
// 				 if($default_url=='no_img') return no_img();
// 				 else return $default_url;
// 			 }
// 		 }

// 		 $url = \Storage::disk('tmp_media_file')->url(
// 			 $media->file
// 		 );

// 		 return $url;

// 	}

//  }





?>
