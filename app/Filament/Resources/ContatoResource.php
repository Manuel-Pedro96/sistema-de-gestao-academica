<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContatoResource\Pages;
use App\Models\Contato;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContatoResource extends Resource
{
    protected static ?string $model = Contato::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationGroup = 'Contatos';

    //public static function form(Form $form): Form
    //{
      //  return $form
           // ->schema([
                /*Forms\Components\Select::make('instituicao_id')
                    ->relationship('instituicao', 'nome_instituicao')
                    ->required(),

                Forms\Components\Select::make('tipo')
                    ->label('Tipo de Contato')
                    ->options([
                        'telefone' => 'Telefone',
                        'email'    => 'E-mail',
                        'whatsapp' => 'WhatsApp',
                    ])
                    ->required(),


                Forms\Components\TextInput::make('valor')
                    ->label('Valor')
                    ->required()
                    ->rules(fn (callable $get, ?Model $record) => [
                        match ($get('tipo')) {
                            'telefone', 'whatsapp' => 'regex:/^[0-9]{9}$/',
                            'email' => 'email',
                            default => 'nullable',
                        },
                        // garante unicidade global
                        Rule::unique('contatos', 'valor')
                            ->ignore($record?->id), // permite editar sem conflito
                    ])
                    ->placeholder(fn (callable $get) => match ($get('tipo')) {
                        'telefone' => 'Ex: 934883403',
                        'whatsapp' => 'Ex: 934883403',
                        'email'    => 'exemplo@email.com',
                        default    => '',
                    }),*/

      //      ]);
    //}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('instituicao.nome_instituicao')
                        ->label('Instituição')
                        ->searchable(),
                Tables\Columns\TextColumn::make('tipo')
                        ->label('Tipo')
                        ->searchable(),
                Tables\Columns\TextColumn::make('valor')
                        ->label('Contato')
                        ->searchable(),
            ])
            ->filters([])
            ->actions([
                //Tables\Actions\EditAction::make(),
                //Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContatos::route('/'),
           // 'create' => Pages\CreateContato::route('/create'),
           // 'edit' => Pages\EditContato::route('/{record}/edit'),
        ];
    }
}
