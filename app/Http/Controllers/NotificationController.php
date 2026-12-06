<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function notificationsMobile()
    {
        $filter = request()->input('filter', '');
        $title = 'Notifications';

        $result = auth()->user()->notifications()
            ->when($filter == 'read', fn($query) => $query->whereNotNull('read_at'))
            ->when($filter == 'unread', fn($query) => $query->whereNull('read_at'))
            ->paginate(10)
            ->withQueryString();

        $inboxs = collect($result)->toArray()['data'];
        $data = [];
        // mapping $inboxs
        foreach ($inboxs as $key => $inbox) {
            $foto_karyawan = DB::table('users')->where('id', $inbox['data']['user_id'])->first('foto_karyawan')->foto_karyawan;
            $inbox['data']['img_url'] = "https://absensi.numartmagelang.com/storage/$foto_karyawan";
            $data[] = $inbox;
        }

        return Response::success('Berhasil Login', [
            'inboxs' => $data
        ], 200);
    }

    public function index()
    {
        $filter = request()->input('filter', '');
        $title = 'Notifications';

        $inboxs = auth()->user()->notifications()
            ->when($filter == 'read', fn($query) => $query->whereNotNull('read_at'))
            ->when($filter == 'unread', fn($query) => $query->whereNull('read_at'))
            ->paginate(10)
            ->withQueryString();

        if (auth()->user()->is_admin == 'admin') {
            return view('notifications.indexAdmin', compact(
                'inboxs',
                'title'
            ));
        } else {
            return view('notifications.index', compact(
                'inboxs',
                'title'
            ));
        }
    }

    public function read()
    {
        $filter = request()->input('filter', '');
        $title = 'Notifications';

        $inboxs = auth()->user()->notifications()
            ->whereNotNull('read_at')
            ->paginate(10)
            ->withQueryString();

        return view('notifications.indexAdmin', compact(
            'inboxs',
            'title'
        ));
    }

    public function unread()
    {
        $filter = request()->input('filter', '');
        $title = 'Notifications';

        $inboxs = auth()->user()->notifications()
            ->whereNull('read_at')
            ->paginate(10)
            ->withQueryString();

        return view('notifications.indexAdmin', compact(
            'inboxs',
            'title'
        ));
    }

    public function readMessage($id)
    {
        $notifikasi = auth()->user()->notifications()->where('id', $id)->whereNull('read_at')->first();
        $notifikasi->markAsRead();
        return redirect($notifikasi->data["action"]);
    }
}
