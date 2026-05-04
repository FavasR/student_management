<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = [
        'student_id', 'subject_id', 'term_id',
        'marks_obtained', 'total_marks', 'grade', 'remarks'
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function term()    { return $this->belongsTo(Term::class); }

    public function getPercentageAttribute()
    {
        return round(($this->marks_obtained / $this->total_marks) * 100, 1);
    }
}