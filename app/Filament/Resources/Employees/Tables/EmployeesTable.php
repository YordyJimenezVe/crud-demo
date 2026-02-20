<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label(__('table.first_name'))
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label(__('table.last_name'))
                    ->searchable(),
                TextColumn::make('position')
                    ->label(__('table.position'))
                    ->searchable(),
                TextColumn::make('department')
                    ->label(__('table.department'))
                    ->searchable(),
                TextColumn::make('hire_date')
                    ->label(__('table.hire_date'))
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('table.status'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label(__('table.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
