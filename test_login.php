use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Check if user exists
$user = DB::table('users')->where('email', 'juan.garcia@gmail.com')->first();

if ($user) {
    echo "User found!\n";
    echo "Email: " . $user->email . "\n";
    echo "Role ID: " . $user->role_id . "\n";
    echo "Password hash: " . substr($user->password, 0, 20) . "...\n";
    
    // Test password
    $testPassword = 'tutor123';
    $matches = Hash::check($testPassword, $user->password);
    echo "Password 'tutor123' matches: " . ($matches ? 'YES' : 'NO') . "\n";
} else {
    echo "User NOT found!\n";
}

// Check tutor
$tutor = DB::table('tutores')->where('email', 'juan.garcia@gmail.com')->first();
if ($tutor) {
    echo "\nTutor found!\n";
    echo "ID: " . $tutor->id . "\n";
    echo "User ID: " . $tutor->user_id . "\n";
    echo "Nombres: " . $tutor->nombres . "\n";
} else {
    echo "\nTutor NOT found!\n";
}
