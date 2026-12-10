<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController as AbstractCrudControllerBase;

/**
 * @template TEntity of object
 *
 * @extends AbstractCrudControllerBase<TEntity>
 */
abstract class AbstractCrudController extends AbstractCrudControllerBase
{
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->showEntityActionsInlined();
    }
}
