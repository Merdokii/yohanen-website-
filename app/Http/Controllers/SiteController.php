namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        // We will pass your dynamic services and products here
        return view('welcome');
    }
}