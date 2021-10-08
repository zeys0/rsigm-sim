<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Users;
use App\User;
use App\UsersGroups;
use App\UsersMenu;
use App\UsersGroupsGetMenu;
use Image;
use Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class UsersController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | UserController
    |--------------------------------------------------------------------------
    |
    | This controller handles the manipualtion of user
    |
   */

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $roles_array = Role::all()->pluck('name', 'id');
        $roles = [];
        foreach ($roles_array as $key => $value) {
            $roles[$key] = $value;
        }
        $rolesid = UsersGroups::all();

        if ($request->ajax()) {
            $dataUsers = Users::with('users_groups')->where('deleted_at', '=', null)->get();
            return Datatables::of($dataUsers)
                ->addIndexColumn()
                ->addColumn(
                    'action',
                    function ($data) {
                        return '<div class="btn-group">
                                    <button class="btn btn-xs btn-warning btn-edit"
                                        data-id="'              . $data->id         . '"
                                        data-id_address="'      . $data->id_address . '"
                                        data-username="'        . $data->username   . '"
                                        data-name="'            . $data->name       . '"
                                        data-email="'           . $data->email      . '">
                                        <i class="icon-note"></i>
                                    </button>
                                    <button id="btn-hapus" class="btn btn-xs btn-danger btn-hapus" 
                                        data-id="'              . $data->id         . '"
                                        data-token="' . csrf_token() . '">
                                        <i class="icon-trash"></i>
                                    </button>
                                </div>';
                    }
                )
                ->make(true);
        };

        return view('user.index', compact('rolesid'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // if (!auth()->user()->can('user.create')) {
        //     abort(403, 'Anda Tidak Diijinkan Melakukan Aksi Ini.');
        // }

        $roles_array = Role::all()->pluck('name', 'id');
        $roles = [];
        foreach ($roles_array as $key => $value) {
            $roles[$key] = $value;
        }

        return view('user.create')->with(compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // if (!auth()->user()->can('user.create')) {
        //     abort(403, 'Anda Tidak Diijinkan Melakukan Aksi Ini.');
        // }

        // $user_details = $request->all();
        // $permissions = $request->input('permissions');
        // $user_details['password'] = bcrypt($user_details['password']);

        // //Buat User
        // $user = User::create($user_details);

        // $role_id = $request->input('role');
        // $role = Role::findOrFail($role_id);
        // $user->assignRole($role->name);

        // $user->givePermissionTo($permissions);

        // alert()->success('Menambahkan User Baru', 'Sukses')->autoclose(4500);
        $validate = $request->validate(
            [
                'name' => 'required',
                'username' => 'required',
                'email' => 'required|max:100|email',
                'password' => 'required|min:6|confirmed',
                'password_confirmation' => 'required',
            ]
        );
        DB::beginTransaction();
        try {
            $user = Users::create(
                [
                    'username' => $request->username,
                    'name' => $request->name,
                    'email' => $request->email,
                    'users_groups_id' => $request->role,
                    'password' => bcrypt($request->password),
                ]
            );
            if ($user) {
                $response = [
                    'status' => true,
                    'message' => 'Data berhasil disimpan'
                ];
            }
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Data gagal disimpan'
            ];
            throw $e;
        }

        DB::commit();
        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // if (!auth()->user()->can('user.edit')) {
        //     abort(403, 'Anda Tidak Diijinkan Melakukan Aksi Ini.');
        // }

        $user = User::findOrFail($id);

        $roles_array = Role::all()->pluck('name', 'id');
        $roles = [];
        foreach ($roles_array as $key => $value) {
            $roles[$key] = $value;
        }

        $misi = $user->getAllPermissions();
        $permission = [];
        foreach ($misi as $perm) {
            $permission[] = $perm->name;
        }

        return view('user.edit')->with(compact('roles', 'permission', 'user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validate = $request->validate(
            [
                'name' => 'required',
                'username' => 'required',
                'email' => 'required|max:100|email',
            ]
        );

        try {
            DB::beginTransaction();
            Users::where('id', '=', $request->id)->update(
                [
                    'username' => $request->username,
                    'name' => $request->name,
                    'email' => $request->email,
                    'users_groups_id' => $request->role,
                ]
            );
            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Data berhasil disimpan'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Data gagal disimpan'
            ];
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $delete = User::destroy($id);
        if ($delete) {
            $response = [
                'status' => true,
                'message' => 'Hapus data sukses.',
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Hapus data gagal.',
            ];
        }

        return response()->json($response);
    }

    /**
     * Shows profile of logged in user.
     *
     * @return \Illuminate\Http\Response
     */
    public function profil($id)
    {
        $user = User::findOrFail($id);

        $roles_array = Role::all()->pluck('name', 'id');
        $roles = [];
        foreach ($roles_array as $key => $value) {
            $roles[$key] = $value;
        }

        $misi = $user->getAllPermissions();
        $permission = [];
        foreach ($misi as $perm) {
            $permission[] = $perm->name;
        }

        return view('user.profile')->with(compact('roles', 'permission', 'user'));
    }

    /**
     * Update Profil User.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function updateProfile(Request $request, $id)
    {
        $password = $request->input('password');

        if (!empty($request->input('password'))) {
            $password = bcrypt($request->input('password'));
        }

        $user = User::findOrFail($id);
        $user->update(
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $password,
            ]
        );

        if ($user) {
            $response   = array(
                'status'    => true,
                'message'   => 'Simpan data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Simpan data gagal.'
            );
        }
        return response()->json($response);
    }

    /**
     * Store Foto User.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function storefotoUpload(Request $request, $id)
    {
        $requestData = $request->all();

        $this->validate(
            $request,
            [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            ]
        );

        if ($request->hasFile('image')) {
            $photo = $request->image;

            // create instance
            $img = Image::make($photo);
            // resize image to fixed size
            $img->resize(585, 585);

            $namafoto = uniqid() . '.png';
            $path = public_path('images/imageuser/' . $namafoto);
            $img->save($path);

            DB::table('users')->where('id', $id)
                ->update(['image' => $namafoto]);
        }

        alert()->success('Upload Foto User', 'Sukses')->autoclose(4500);

        return redirect()->back();
    }

    /**
     * Mengecek apakah user ada
     * 
     * @param Request $request menerima data
     * 
     * @return mixed
     */
    public function check_user_exist(Request $request)
    {
        if ($request->id != null || $request->id != '') {
            $check = User::whereNotIn('id', [$request->id])->where($request->type, '=', $request->value)->count();
        } else {
            $check = User::where($request->type, '=', $request->value)->count();
        }

        if ($check != 0) {
            $response = [
                'status' => false,
                'message' => ucfirst($request->type) . ' tidak tersedia'
            ];
        } else {
            $response = [
                'status' => true,
                'message' => ucfirst($request->type) . ' tersedia'
            ];
        }

        return response()->json($response);
    }

    /**
     * Request data untuk list user dan akses menunya
     * 
     * @param Request $request untuk menerima request
     * 
     * @return mixed
     */
    public function getUsersGroups(Request $request)
    {
        $dataUser           = UsersGroups::where('deleted_at', '=', null)->get();
        $dataUsersMenu      = UsersMenu::where('deleted_at', '=', null)->where('menu_is_main', '=', '0')
            ->orderBy('menu_sort', 'asc')
            ->get();
        $dataUsersSubMenu   = UsersMenu::where('deleted_at', '=', null)->where('menu_is_main', '!=', '0')->get()->sortBy('menu_sort');
        $dataAllUsersMenu   = UsersMenu::where('deleted_at', '=', null)->pluck('menu_name')->toArray();
        $cleanSpaces        = array_map('trim', $dataAllUsersMenu);
        $unique             = array_unique($cleanSpaces);
        $duplicates         = array_diff_assoc($cleanSpaces, $unique);
        $duplicates         = array_unique($duplicates);

        // foreach($dataUsersSubMenu as $menu) {
        //     if ($menu->menu_is_main == null) {
        //         print_r($menu);
        //     }
        // }

        // die;
        if ($request->ajax()) {
            return DataTables::of($dataUser)
                ->addColumn(
                    'action',
                    function ($dataUser) {
                        if ($dataUser->id == '1' || $dataUser->id == '2') {
                            if (Auth::user()->users_groups_id == 1) {
                                $button = '<div class="btn-group">
                                    <button class="btn btn-warning btn-xs btn-edit"
                                    data-id="' . $dataUser->id . '"
                                    data-nama="' . $dataUser->groups_name . '">
                                    <i class="icon-note"></i></button>
                                    <button class="btn btn-xs btn-danger btn-delete"
                                    data-id="' . $dataUser->id . '"
                                    data-token="' . csrf_token() . '" disabled>
                                    <i class="icon-trash"></i></button>
                                </div>';
                            } else {
                                $button = '<div class="btn-group">
                                    <button class="btn btn-warning btn-xs btn-edit"
                                    data-id="' . $dataUser->id . '"
                                    data-nama="' . $dataUser->groups_name . '" disabled>
                                    <i class="icon-note"></i></button>
                                    <button class="btn btn-xs btn-danger btn-delete"
                                    data-id="' . $dataUser->id . '"
                                    data-token="' . csrf_token() . '" disabled>
                                    <i class="icon-trash"></i></button>
                                </div>';
                            }
                            
                            return $button;
                        } else {
                            $button = '<div class="btn-group">
                                    <button class="btn btn-warning btn-xs btn-edit"
                                    data-id="' . $dataUser->id . '"
                                    data-nama="' . $dataUser->groups_name . '">
                                    <i class="icon-note"></i></button>
                                    <button class="btn btn-xs btn-danger btn-delete"
                                    data-id="' . $dataUser->id . '"
                                    data-token="' . csrf_token() . '">
                                    <i class="icon-trash"></i></button>
                                </div>';
                            return $button;
                        }
                    }
                )
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('pages.admin.users_groups', compact('dataUsersMenu', 'dataUsersSubMenu', 'duplicates'));
    }

    /**
     * Masukkan data ke dalam data users_groups_get_menu
     * 
     * @param Request $request menerima data
     * 
     * @return mixed
     */
    public function storeUsersGroups(Request $request)
    {
        DB::beginTransaction();
        try {
            $checkData = UsersGroups::where('groups_name', '=', $request->groups_name)->count();
            if ($checkData >= 1) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Nama group sudah tersedia'
                    ]
                );
            }
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
        try {
            $insert = UsersGroups::create(
                [
                    'groups_name' => $request->groups_name
                ]
            );
            for ($i = 0; $i < count($request->permissions); $i++) {
                UsersGroupsGetMenu::create(
                    [
                        'users_groups_id' => $insert->id,
                        'users_menu_id' => $request->permissions[$i]
                    ]
                );
            }
            $response = [
                'status' => true,
                'message' => 'Berhasil menambahkan data'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal menambahkan data'
            ];
            return response()->json($response);
        }

        DB::commit();
        return response()->json($response);
    }

    /**
     * Update data usersgroups dengan menunya
     * 
     * @param Request $request menerima data
     * 
     * @return mixed
     */
    public function updateUsersGroups(Request $request)
    {
        DB::beginTransaction();
        try {
            $checkData = UsersGroups::where('groups_name', '=', $request->groups_name)->whereNotIn('id', ["$request->id"])->count();
            if ($checkData >= 1) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Nama group sudah tersedia'
                    ]
                );
            }
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }

        try {
            $update = UsersGroups::find($request->id);
            $deleteData = UsersGroupsGetMenu::where('users_groups_id', '=', $request->id)->delete();
            $processUpdate = $update->update(
                [
                    'groups_name' => $request->groups_name,
                ]
            );
            for ($i = 0; $i < count($request->permissions); $i++) {
                UsersGroupsGetMenu::create(
                    [
                        'users_groups_id' => $request->id,
                        'users_menu_id' => $request->permissions[$i]
                    ]
                );
            }
            $response = [
                'status' => true,
                'message' => 'Berhasil mengedit data'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal megedit data'
            ];
        }

        DB::commit();
        return response()->json($response);
    }

    /**
     * Menghapus data user groups
     * 
     * @param Request $request menerima data
     * 
     * @return mixed
     */
    public function deleteUsersGroups(Request $request)
    {
        DB::beginTransaction();
        try {
            $checkUsers = Users::where('users_groups_id', '=', $request->id)->count();
            if ($checkUsers != 0) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Tidak dapat menghapus users groups karena tertaut dengan user.'
                    ]
                );
            }
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }

        try {
            $delete = UsersGroups::find($request->id);
            $delete->delete();
            UsersGroupsGetMenu::where('users_groups_id', '=', $request->id)->delete();
            $response = [
                'status' => true,
                'message' => 'Berhasil menghapus data'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal menghapus data'
            ];
        }

        DB::commit();
        return response()->json($response);
    }

    /**
     * Mendapatkan list groups menu dari groups id
     * 
     * @param Request $request menerima data
     * 
     * @return mixed
     */
    public function getGroupsMenu(Request $request)
    {
        $data = UsersGroupsGetMenu::with('users_menu')->where('users_groups_id', '=', $request->id)->get();
        $response = [
            'status' => true,
            'data' => $data
        ];

        return response()->json($response);
    }
}
