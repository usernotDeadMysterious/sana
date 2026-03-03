namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
public function index()
{
$artists = Artist::latest()->paginate(10);
return view('artists.index', compact('artists'));
}

public function create()
{
return view('artists.create');
}

public function store(Request $request)
{
$request->validate([
'name' => 'required|string|max:150',
'age' => 'required|integer',
'gender' => 'required',
'qualification' => 'required|string|max:150',
'contact' => 'required|string|max:20',
'current_status' => 'required',
'cv_path' => 'nullable|file|mimes:pdf,doc,docx',
'profile_photo_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);

$data = $request->all();

if ($request->hasFile('cv_path')) {
$data['cv_path'] = $request->file('cv_path')->store('cvs', 'public');
}

if ($request->hasFile('profile_photo_path')) {
$data['profile_photo_path'] = $request->file('profile_photo_path')->store('profiles', 'public');
}

Artist::create($data);

return redirect()->route('artists.index')
->with('success', 'Artist created successfully.');
}

public function show(Artist $artist)
{
return view('artists.show', compact('artist'));
}

public function edit(Artist $artist)
{
return view('artists.edit', compact('artist'));
}

public function update(Request $request, Artist $artist)
{
$request->validate([
'name' => 'required|string|max:150',
'age' => 'required|integer',
'gender' => 'required',
'qualification' => 'required|string|max:150',
'contact' => 'required|string|max:20',
'current_status' => 'required',
]);

$data = $request->all();

if ($request->hasFile('cv_path')) {
$data['cv_path'] = $request->file('cv_path')->store('cvs', 'public');
}

if ($request->hasFile('profile_photo_path')) {
$data['profile_photo_path'] = $request->file('profile_photo_path')->store('profiles', 'public');
}

$artist->update($data);

return redirect()->route('artists.index')
->with('success', 'Artist updated successfully.');
}

public function destroy(Artist $artist)
{
$artist->delete();

return redirect()->route('artists.index')
->with('success', 'Artist deleted successfully.');
}
}