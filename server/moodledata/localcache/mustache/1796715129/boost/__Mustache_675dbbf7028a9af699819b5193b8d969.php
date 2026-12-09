<?php

class __Mustache_675dbbf7028a9af699819b5193b8d969 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card">
';
        $buffer .= $indent . '    <div class="kopere_dashboard-student-grid">
';
        $buffer .= $indent . '        <div class="form-group" style="position: relative;">
';
        $buffer .= $indent . '            <label for="kopere_dashboard-users-search">';
        $value = $context->find('str');
        $buffer .= $this->sectionF5cd32fde4b67a26955af556dc3149f2($context, $indent, $value);
        $buffer .= '</label>
';
        $buffer .= $indent . '            <div class="input-group">
';
        $buffer .= $indent . '                <input type="text"
';
        $buffer .= $indent . '                       id="kopere_dashboard-users-search"
';
        $buffer .= $indent . '                       class="form-control"
';
        $buffer .= $indent . '                       name="q"
';
        $buffer .= $indent . '                       value="';
        $value = $this->resolveValue($context->find('q'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '"
';
        $buffer .= $indent . '                       placeholder="';
        $value = $this->resolveValue($context->find('placeholder'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '"
';
        $buffer .= $indent . '                       autocomplete="off">
';
        $buffer .= $indent . '                <div class="input-group-append">
';
        $buffer .= $indent . '                    <button type="button" class="btn btn-primary" id="kopere_dashboard-users-search-btn">
';
        $buffer .= $indent . '                        ';
        $value = $context->find('str');
        $buffer .= $this->section778916cb3e377f0db0252fab9341c0c1($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '                    </button>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '            <small class="form-text text-muted">';
        $value = $this->resolveValue($context->find('help'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</small>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <div id="kopere_dashboard-users-suggest"
';
        $buffer .= $indent . '                 class="list-group"
';
        $buffer .= $indent . '                 style="position: absolute; left: 0; right: 0; top: 86px; z-index: 10; display: none;"></div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $value = $context->find('q');
        if (empty($value)) {
            
            $buffer .= $indent . '        <h4 style="margin: 0 0 12px 0;">';
            $value = $this->resolveValue($context->find('emptytitle'), $context);
            $buffer .= ($value === null ? '' : $value);
            $buffer .= '</h4>
';
        }
        $buffer .= $indent . '
';
        $value = $context->find('hasresults');
        $buffer .= $this->section3fd0fc11a75fbbfc9bd3cb8385567cb7($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hasresults');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-info" style="margin-bottom: 0;">';
            $value = $this->resolveValue($context->find('noresults'), $context);
            $buffer .= ($value === null ? '' : $value);
            $buffer .= '</div>
';
        }
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionF5cd32fde4b67a26955af556dc3149f2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'search_label, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'search_label, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section778916cb3e377f0db0252fab9341c0c1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'search, core';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'search, core';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEe330d62f11fdc3aa083cd5e69f32b33(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_name, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_name, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE5d785df9225c3724360308631183041(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_username, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_username, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE0624d47b908f609847854e0f4b0eadb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_email, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_email, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section652db1095dc49c3a163ad2bf7e6b2bac(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_lastaccess, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_lastaccess, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA0c80bb15d747f288dae41eb8969a445(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_actions, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_actions, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE337b0bd50aa53e612c8e5839e7721a8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table-warning';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table-warning';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section32f9276c28df3c07c5c74bfeb2dc7d95(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_open, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_open, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8efc7cbfd8569b3d8a06ef73b2645e9a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_profile, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_profile, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE4e884736e46e63029ac1d8908359784(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr class="{{#suspended}}table-warning{{/suspended}}">
                    <td>
                        <img src="{{{picture}}}" alt=""
                             style="width: 28px; height: 28px; border-radius: 14px; margin-right: 8px;">
                        <strong><a href="{{{viewurl}}}">{{{name}}}</a></strong>
                    </td>
                    <td>{{{username}}}</td>
                    <td>{{{email}}}</td>
                    <td>{{{lastaccess}}}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{{viewurl}}}">
                            {{#str}}action_open, koperedashboard_users{{/str}}</a>
                        <a class="btn btn-secondary btn-sm" href="{{{profileurl}}}">
                            {{#str}}action_profile, koperedashboard_users{{/str}}</a>
                    </td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr class="';
                $value = $context->find('suspended');
                $buffer .= $this->sectionE337b0bd50aa53e612c8e5839e7721a8($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                    <td>
';
                $buffer .= $indent . '                        <img src="';
                $value = $this->resolveValue($context->find('picture'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" alt=""
';
                $buffer .= $indent . '                             style="width: 28px; height: 28px; border-radius: 14px; margin-right: 8px;">
';
                $buffer .= $indent . '                        <strong><a href="';
                $value = $this->resolveValue($context->find('viewurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a></strong>
';
                $buffer .= $indent . '                    </td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('username'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('email'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('lastaccess'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>
';
                $buffer .= $indent . '                        <a class="btn btn-primary btn-sm" href="';
                $value = $this->resolveValue($context->find('viewurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->section32f9276c28df3c07c5c74bfeb2dc7d95($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                        <a class="btn btn-secondary btn-sm" href="';
                $value = $this->resolveValue($context->find('profileurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->section8efc7cbfd8569b3d8a06ef73b2645e9a($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                    </td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3fd0fc11a75fbbfc9bd3cb8385567cb7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-card-table">
            <thead>
            <tr>
                <th>{{#str}}col_name, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_username, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_email, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_lastaccess, koperedashboard_users{{/str}}</th>
                <th style="width: 220px;">{{#str}}col_actions, koperedashboard_users{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#results}}
                <tr class="{{#suspended}}table-warning{{/suspended}}">
                    <td>
                        <img src="{{{picture}}}" alt=""
                             style="width: 28px; height: 28px; border-radius: 14px; margin-right: 8px;">
                        <strong><a href="{{{viewurl}}}">{{{name}}}</a></strong>
                    </td>
                    <td>{{{username}}}</td>
                    <td>{{{email}}}</td>
                    <td>{{{lastaccess}}}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{{viewurl}}}">
                            {{#str}}action_open, koperedashboard_users{{/str}}</a>
                        <a class="btn btn-secondary btn-sm" href="{{{profileurl}}}">
                            {{#str}}action_profile, koperedashboard_users{{/str}}</a>
                    </td>
                </tr>
            {{/results}}
            </tbody>
        </table>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionEe330d62f11fdc3aa083cd5e69f32b33($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionE5d785df9225c3724360308631183041($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionE0624d47b908f609847854e0f4b0eadb($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section652db1095dc49c3a163ad2bf7e6b2bac($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th style="width: 220px;">';
                $value = $context->find('str');
                $buffer .= $this->sectionA0c80bb15d747f288dae41eb8969a445($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('results');
                $buffer .= $this->sectionE4e884736e46e63029ac1d8908359784($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
