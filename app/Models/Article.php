<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

/**
 * @use HasFactory<\Database\Factories\ArticleFactory>
 */
class Article extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug', 'section', 'cover', 'intro',
        'content',
    ];

    public const SECTIONS = ['ثقافة','علوم','مجتمع','تقنية','حياة'];
    public const COVERS = [
        'book' => 'كتاب مفتوح في ضوء النافذة',
        'flight' => 'طيور تعبر التلال',
        'city' => 'بيوت على سفح الجبل',
        'orbit' => 'مدارات في سماء الليل',
        'sea' => 'شراع في عرض البحر',
        'grove' => 'شجر السرو عند الغروب',
    ];

    public function uploadedCover(): ?string
    {
        return preg_match('/^[a-f0-9]{24}\.(jpg|png|webp)$/D', $this->cover ?? '')
            ? 'covers/'.$this->cover : null;
    }

    public function coverUrl(string $variant = 'full'): string
    {
        if ($path = $this->uploadedCover()) {
            return asset('storage/'.$path);
        }

        $suffix = match ($variant) {
            'card' => '-card.webp',
            'share' => '-share.jpg',
            default => '.webp',
        };

        return asset('mihbar/'.$this->artwork().$suffix);
    }

    public function artwork(): string
    {
        if (isset(self::COVERS[$this->cover])) {
            return $this->cover;
        }
        $i = array_search($this->section, self::SECTIONS, true);
        return array_keys(self::COVERS)[$i === false ? ($this->id - 1) % count(self::COVERS) : $i];
    }

    public static function digits($value): string
    {
        return str_replace(range(0,9), mb_str_split('٠١٢٣٤٥٦٧٨٩'), (string) $value);
    }

    public function duration(): string
    {
        $n = max(1, (int) ceil(count(preg_split('/\s+/u', trim($this->content))) / 200));
        return match ($n) {
            1 => 'دقيقة قراءة',
            2 => 'دقيقتان للقراءة',
            default => self::digits($n).($n <= 10 ? ' دقائق قراءة' : ' دقيقة قراءة'),
        };
    }

    protected static function booted(): void{
        static::deleted(function (Article $article) {
            if ($path = $article->uploadedCover()) {
                Storage::disk('public')->delete($path);
            }
        });

        static::creating(function(Article $article){
            $base=Str::slug($article->title)?:'artical';
            $slug = Str::substr($base,0,255);
            $i = 1;
            while (static::where('slug', $slug)->exists()) {
                $slug = Str::substr($base,0,240).'-'.$i++;
            }
            $article->slug = $slug;
        });
    }
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function isReactedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->reactions()->where('user_id', $user->id)->exists();
    }

    public function excerpt(int $length = 160): string
    {
        return Str::limit(strip_tags($this->content), $length);
    }
}
