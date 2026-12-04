<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function markAsRead($id)
    {
        $notif = Notifikasi::where('user_id', Auth::id())->findOrFail($id);
        $notif->update(['is_read' => 1]);
        return redirect()->back();
    }

    public function markAllRead()
    {
        Notifikasi::where('user_id', Auth::id())->update(['is_read' => 1]);
        return redirect()->back();
    }
}