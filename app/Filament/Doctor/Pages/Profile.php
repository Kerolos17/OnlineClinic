<?php

namespace App\Filament\Doctor\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * @property Form $form
 */
class Profile extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static string $view = 'filament.doctor.pages.profile';

    protected static ?int $navigationSort = 20;

    protected static ?string $slug = 'profile';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('doctor.profile.title');
    }

    public function getTitle(): string
    {
        return __('doctor.profile.title');
    }

    public function mount(): void
    {
        $this->form->fill($this->getDefaultData());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('doctor.profile.personal_info'))
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label(__('doctor.profile.profile_image'))
                            ->image()
                            ->imageEditor()
                            ->directory('doctors')
                            ->disk('public')
                            ->getUploadedFileNameForStorageUsing(fn ($file) => (string) str()->uuid().'.'.$file->getClientOriginalExtension())
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name_en')
                                    ->label(__('doctor.profile.name_en'))
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('name_ar')
                                    ->label(__('doctor.profile.name_ar'))
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Forms\Components\TextInput::make('email')
                            ->label(__('doctor.profile.email'))
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('phone')
                            ->label(__('doctor.profile.phone'))
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\Textarea::make('bio_en')
                            ->label(__('doctor.profile.bio_en'))
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('bio_ar')
                            ->label(__('doctor.profile.bio_ar'))
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('specialization_id')
                                    ->label(__('doctor.profile.specialization'))
                                    ->relationship('specialization', 'name_en')
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\TextInput::make('experience_years')
                                    ->label(__('doctor.profile.experience_years'))
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(60),
                            ]),

                        Forms\Components\Select::make('languages')
                            ->label(__('doctor.profile.languages'))
                            ->options([
                                'en' => 'English',
                                'ar' => 'Arabic',
                                'fr' => 'French',
                                'de' => 'German',
                                'es' => 'Spanish',
                                'it' => 'Italian',
                                'ru' => 'Russian',
                                'zh' => 'Chinese',
                            ])
                            ->multiple()
                            ->searchable(),

                        Forms\Components\TextInput::make('consultation_price')
                            ->label(__('doctor.profile.consultation_price'))
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->step(0.01),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('doctor.profile.password'))
                    ->description(__('doctor.profile.password_help'))
                    ->schema([
                        Forms\Components\TextInput::make('current_password')
                            ->label(__('doctor.profile.current_password'))
                            ->password()
                            ->requiredWith('password')
                            ->currentPassword(),

                        Forms\Components\TextInput::make('password')
                            ->label(__('doctor.profile.new_password'))
                            ->password()
                            ->confirmed()
                            ->minLength(8)
                            ->nullable(),

                        Forms\Components\TextInput::make('password_confirmation')
                            ->label(__('doctor.profile.confirm_password'))
                            ->password()
                            ->nullable(),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        try {
            $user = Auth::user();
            $doctor = $user->doctor;

            // Update user fields
            $userData = array_filter($data, fn ($key) => in_array($key, ['name_en', 'name_ar', 'email', 'phone']), ARRAY_FILTER_USE_KEY);
            if (!empty($userData)) {
                $user->update($userData);
            }

            // Update doctor fields
            $doctorData = array_filter($data, fn ($key) => in_array($key, [
                'specialization_id',
                'bio_en',
                'bio_ar',
                'experience_years',
                'languages',
                'consultation_price',
            ]), ARRAY_FILTER_USE_KEY);
            
            if (!empty($doctorData)) {
                $doctor->update($doctorData);
            }

            // Handle image upload
            if (isset($data['image']) && $data['image']) {
                // Delete old image if exists
                if ($doctor->image && Storage::disk('public')->exists($doctor->image)) {
                    Storage::disk('public')->delete($doctor->image);
                }
                $doctor->update(['image' => $data['image']]);
            }

            // Handle password update
            if (!empty($data['password'])) {
                $user->update(['password' => $data['password']]);
            }

            Notification::make()
                ->title(__('doctor.profile.saved'))
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Failed to save profile: '.$e->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function getDefaultData(): array
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        return [
            'name_en' => $user->name_en ?? '',
            'name_ar' => $user->name_ar ?? '',
            'email' => $user->email ?? '',
            'phone' => $user->phone ?? '',
            'specialization_id' => $doctor->specialization_id ?? '',
            'bio_en' => $doctor->bio['en'] ?? '',
            'bio_ar' => $doctor->bio['ar'] ?? '',
            'experience_years' => $doctor->experience_years ?? '',
            'languages' => $doctor->languages ?? ['en', 'ar'],
            'consultation_price' => $doctor->consultation_price ?? 0,
        ];
    }

    public static function canAccess(): bool
    {
        return Auth::check() && Auth::user()->doctor !== null;
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}