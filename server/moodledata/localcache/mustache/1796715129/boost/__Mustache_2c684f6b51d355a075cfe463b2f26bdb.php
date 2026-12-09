<?php

class __Mustache_2c684f6b51d355a075cfe463b2f26bdb extends Mustache_Template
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
        $buffer .= $indent . '    <div style="display: flex; align-items: center; gap: 16px;">
';
        $buffer .= $indent . '        <img src="';
        $value = $this->resolveValue($context->find('picture'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '" alt="" style="width: 72px; height: 72px; border-radius: 36px;">
';
        $buffer .= $indent . '        <div style="flex: 1;">
';
        $buffer .= $indent . '            <div style="font-size: 22px; font-weight: 700; line-height: 1.2;">';
        $value = $this->resolveValue($context->find('name'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '            <div style="opacity: .85;">
';
        $buffer .= $indent . '                <span>';
        $value = $this->resolveValue($context->find('username'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</span>
';
        $buffer .= $indent . '                <span style="margin: 0 8px;">•</span>
';
        $buffer .= $indent . '                <span>';
        $value = $this->resolveValue($context->find('email'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</span>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '            <div style="margin-top: 8px;">
';
        $buffer .= $indent . '                <a class="btn btn-link p-0" href="';
        $value = $this->resolveValue($context->find('searchurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">← ';
        $value = $context->find('str');
        $buffer .= $this->section778916cb3e377f0db0252fab9341c0c1($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-student-grid"
';
        $buffer .= $indent . '     style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
';
        $value = $context->find('metrics');
        $buffer .= $this->section9f5fe5d0a6a6279bf256b7d6d1915dc7($context, $indent, $value);
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $value = $context->find('bi');
        $buffer .= $this->sectionCd75bccae1f4db924faca513f36cb9b9($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <h4 style="margin: 0 0 12px 0;">';
        $value = $context->find('str');
        $buffer .= $this->section7c384a21e082e6eea89a8860bd2e56d6($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
';
        $value = $context->find('quicklinks');
        $buffer .= $this->sectionE0c1e8cee260ebea9a42ba9c35b164a4($context, $indent, $value);
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $value = $context->find('hascohorts');
        $buffer .= $this->section60171f3f226188c29144474dd5b66c3d($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <h4 style="margin: 0 0 12px 0;">';
        $value = $context->find('str');
        $buffer .= $this->sectionE2913ab038dd560866f121ef2792ee3b($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '
';
        $value = $context->find('hascourses');
        $buffer .= $this->section3d7845640474311cd1a935803f4ba193($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hascourses');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-light" style="margin-bottom: 0;">-</div>
';
        }
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasreportcards');
        $buffer .= $this->section52ccecd3ad0708a1c59ff9dff0bd3a29($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <h4 style="margin: 0 0 12px 0;">';
        $value = $context->find('str');
        $buffer .= $this->sectionEc0acc6d97cc299119ad8f0391d3b531($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '
';
        $value = $context->find('hascontracts');
        $buffer .= $this->section00bb743324c2f91b3a32caf5dc759f8d($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hascontracts');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-light" style="margin-bottom: 0;">-</div>
';
        }
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <h4 style="margin: 0 0 12px 0;">';
        $value = $context->find('str');
        $buffer .= $this->section9a68b192dab3276e89493302bbc5e019($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasplans');
        $buffer .= $this->sectionE9074915e78ea7c63ce2420296aeb40e($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hasplans');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-light" style="margin-bottom: 0;">-</div>
';
        }
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <h4 style="margin: 0 0 12px 0;">';
        $value = $context->find('str');
        $buffer .= $this->section74880ce1fc73048cefc1dc3cbc83fa6d($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasrequests');
        $buffer .= $this->sectionC36ffdbb70aa08e3c77dc26d7af5cce8($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hasrequests');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-light" style="margin-bottom: 0;">-</div>
';
        }
        $buffer .= $indent . '</div>
';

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

    private function section9f5fe5d0a6a6279bf256b7d6d1915dc7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="kopere_dashboard-card" style="margin: 0;">
            <div style="opacity: .75; font-size: 13px;">{{{label}}}</div>
            <div style="font-size: 26px; font-weight: 800; line-height: 1.1;">{{{value}}}</div>
        </div>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <div class="kopere_dashboard-card" style="margin: 0;">
';
                $buffer .= $indent . '            <div style="opacity: .75; font-size: 13px;">';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            <div style="font-size: 26px; font-weight: 800; line-height: 1.1;">';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCd75bccae1f4db924faca513f36cb9b9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{> local_kopere_dashboard/bi_entity_reports}}
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                if ($partial = $this->mustache->loadPartial('local_kopere_dashboard/bi_entity_reports')) {
                    $buffer .= $partial->renderInternal($context, $indent . '    ');
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7c384a21e082e6eea89a8860bd2e56d6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'quick_links, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'quick_links, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE0c1e8cee260ebea9a42ba9c35b164a4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <a class="btn btn-{{{type}}} btn-sm" href="{{{url}}}">{{{title}}}</a>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <a class="btn btn-';
                $value = $this->resolveValue($context->find('type'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= ' btn-sm" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD71e164a29e489c69715291a75980052(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'section_cohorts, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'section_cohorts, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section217e1c95aa6654a34eb72276ded93834(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <li>{{{name}}}</li>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <li>';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section60171f3f226188c29144474dd5b66c3d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card" style="margin-top: 16px;">
        <h4 style="margin: 0 0 12px 0;">{{#str}}section_cohorts, koperedashboard_users{{/str}}</h4>
        <ul style="margin: 0;">
            {{#cohorts}}
                <li>{{{name}}}</li>
            {{/cohorts}}
        </ul>
    </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top: 16px;">
';
                $buffer .= $indent . '        <h4 style="margin: 0 0 12px 0;">';
                $value = $context->find('str');
                $buffer .= $this->sectionD71e164a29e489c69715291a75980052($context, $indent, $value);
                $buffer .= '</h4>
';
                $buffer .= $indent . '        <ul style="margin: 0;">
';
                $value = $context->find('cohorts');
                $buffer .= $this->section217e1c95aa6654a34eb72276ded93834($context, $indent, $value);
                $buffer .= $indent . '        </ul>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE2913ab038dd560866f121ef2792ee3b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'section_courses, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'section_courses, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD8a9269c9da0444f4532f549376a880c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_id, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_id, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5553b241f0cf82e2a11f15e435f765ba(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_fullname, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_fullname, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3ead6f3a4828a8fbb1ed0ae68745a4a5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_shortname, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_shortname, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section55684f52a7dd1bea33d87231c3f4d4ea(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{{id}}}</td>
                    <td><a href="{{{url}}}">{{{name}}}</a></td>
                    <td>{{{shortname}}}</td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td><a href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('shortname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3d7845640474311cd1a935803f4ba193(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-card-table">
            <thead>
            <tr>
                <th>{{#str}}col_id, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_fullname, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_shortname, koperedashboard_users{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#courses}}
                <tr>
                    <td>{{{id}}}</td>
                    <td><a href="{{{url}}}">{{{name}}}</a></td>
                    <td>{{{shortname}}}</td>
                </tr>
            {{/courses}}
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
                $buffer .= $this->sectionD8a9269c9da0444f4532f549376a880c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section5553b241f0cf82e2a11f15e435f765ba($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section3ead6f3a4828a8fbb1ed0ae68745a4a5($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('courses');
                $buffer .= $this->section55684f52a7dd1bea33d87231c3f4d4ea($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section04cbde5a3bd76e886690b7ed43f6252e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'menu_title, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'menu_title, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7b8a3e7f3635f14de9f8ffb9e26b4521(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td><a href="{{{url}}}" target="_blank">{{{name}}}</a></td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td><a href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" target="_blank">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a></td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section52ccecd3ad0708a1c59ff9dff0bd3a29(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card" style="margin-top: 16px;">
        <h4 style="margin: 0 0 12px 0;">{{#str}}menu_title, koperedashboard_reportcard{{/str}}</h4>
        <table class="table table-striped kopere_dashboard-card-table">
            {{#reportcards}}
                <tr>
                    <td><a href="{{{url}}}" target="_blank">{{{name}}}</a></td>
                </tr>
            {{/reportcards}}
        </table>
    </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top: 16px;">
';
                $buffer .= $indent . '        <h4 style="margin: 0 0 12px 0;">';
                $value = $context->find('str');
                $buffer .= $this->section04cbde5a3bd76e886690b7ed43f6252e($context, $indent, $value);
                $buffer .= '</h4>
';
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table">
';
                $value = $context->find('reportcards');
                $buffer .= $this->section7b8a3e7f3635f14de9f8ffb9e26b4521($context, $indent, $value);
                $buffer .= $indent . '        </table>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEc0acc6d97cc299119ad8f0391d3b531(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'section_contracts, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'section_contracts, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCf4b2ead9a972ffd1c0901c46bba8ad0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_contract, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_contract, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section81f756c96bb2f7e756802cd579ab78de(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_course, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_course, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD9bd9767ff1f1c45f28ce448519ad159(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_timeaccepted, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_timeaccepted, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section96d8f7878c081997c08a922eb387050a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_readseconds, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_readseconds, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE88b1d54ee838626c841fbee4efb53d3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{{contract}}}</td>
                    <td>{{{course}}}</td>
                    <td>{{{timeaccepted}}}</td>
                    <td>{{{readseconds}}}</td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('contract'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('course'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('timeaccepted'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('readseconds'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section00bb743324c2f91b3a32caf5dc759f8d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-card-table">
            <thead>
            <tr>
                <th>{{#str}}col_contract, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_course, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_timeaccepted, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_readseconds, koperedashboard_users{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#contracts}}
                <tr>
                    <td>{{{contract}}}</td>
                    <td>{{{course}}}</td>
                    <td>{{{timeaccepted}}}</td>
                    <td>{{{readseconds}}}</td>
                </tr>
            {{/contracts}}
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
                $buffer .= $this->sectionCf4b2ead9a972ffd1c0901c46bba8ad0($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section81f756c96bb2f7e756802cd579ab78de($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionD9bd9767ff1f1c45f28ce448519ad159($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section96d8f7878c081997c08a922eb387050a($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('contracts');
                $buffer .= $this->sectionE88b1d54ee838626c841fbee4efb53d3($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9a68b192dab3276e89493302bbc5e019(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'section_payments, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'section_payments, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBad74e309f0fdb9bfc0f10df768121a7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_plan, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_plan, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1f8be0d5f2c18eb86708f9f4eed20bda(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_status, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_status, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3588026529d5e504523435b430b618b9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_dueday, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_dueday, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF480dc957eaef1db92c0634b0644c975(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_installments, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_installments, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1724c0c01c1e6f247e2a696a626327c6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_amount, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_amount, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFeecbf543a8dda24d76591623d81cb17(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_pending, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_pending, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC2b8217ede652a87a3d1311ed2d1e1be(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_paid, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_paid, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5fbc57437136cee7a4f1400f6d49e933(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_overdue, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_overdue, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD6a9bf37e5cdb74c4bc1027439dccdc2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_nextdue, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_nextdue, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9f1c92d49f3b4ab310fd317233d0a55f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{{plan}}}</td>
                    <td>{{{status}}}</td>
                    <td>{{{dueday}}}</td>
                    <td>{{{installments}}}</td>
                    <td>{{{amount}}}</td>
                    <td>{{{pending}}}</td>
                    <td>{{{paid}}}</td>
                    <td>{{{overdue}}}</td>
                    <td>{{{nextdue}}}</td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('plan'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('status'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('dueday'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('installments'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('amount'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('pending'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('paid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('overdue'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('nextdue'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE9074915e78ea7c63ce2420296aeb40e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-card-table">
            <thead>
            <tr>
                <th>{{#str}}col_plan, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_status, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_dueday, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_installments, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_amount, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_pending, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_paid, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_overdue, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_nextdue, koperedashboard_users{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#plans}}
                <tr>
                    <td>{{{plan}}}</td>
                    <td>{{{status}}}</td>
                    <td>{{{dueday}}}</td>
                    <td>{{{installments}}}</td>
                    <td>{{{amount}}}</td>
                    <td>{{{pending}}}</td>
                    <td>{{{paid}}}</td>
                    <td>{{{overdue}}}</td>
                    <td>{{{nextdue}}}</td>
                </tr>
            {{/plans}}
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
                $buffer .= $this->sectionBad74e309f0fdb9bfc0f10df768121a7($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section1f8be0d5f2c18eb86708f9f4eed20bda($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section3588026529d5e504523435b430b618b9($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionF480dc957eaef1db92c0634b0644c975($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section1724c0c01c1e6f247e2a696a626327c6($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionFeecbf543a8dda24d76591623d81cb17($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionC2b8217ede652a87a3d1311ed2d1e1be($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section5fbc57437136cee7a4f1400f6d49e933($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionD6a9bf37e5cdb74c4bc1027439dccdc2($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('plans');
                $buffer .= $this->section9f1c92d49f3b4ab310fd317233d0a55f($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section74880ce1fc73048cefc1dc3cbc83fa6d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'section_requests, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'section_requests, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD4c5b57fd57968cbcf7000ab93daa8dc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_subject, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_subject, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section24305124716f2c728e612f0a7c920fa3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_category, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_category, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section235de9e5da3405f388c44567e3bdc543(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_created, koperedashboard_users';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_created, koperedashboard_users';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7286d2a7c7348d47672eb54759851ec1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td><a href="{{{url}}}">{{{id}}}</a></td>
                    <td>{{{subject}}}</td>
                    <td>{{{status}}}</td>
                    <td>{{{category}}}</td>
                    <td>{{{course}}}</td>
                    <td>{{{timecreated}}}</td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td><a href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('subject'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('status'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('category'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('course'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('timecreated'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC36ffdbb70aa08e3c77dc26d7af5cce8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-card-table">
            <thead>
            <tr>
                <th>{{#str}}col_id, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_subject, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_status, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_category, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_course, koperedashboard_users{{/str}}</th>
                <th>{{#str}}col_created, koperedashboard_users{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#requests}}
                <tr>
                    <td><a href="{{{url}}}">{{{id}}}</a></td>
                    <td>{{{subject}}}</td>
                    <td>{{{status}}}</td>
                    <td>{{{category}}}</td>
                    <td>{{{course}}}</td>
                    <td>{{{timecreated}}}</td>
                </tr>
            {{/requests}}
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
                $buffer .= $this->sectionD8a9269c9da0444f4532f549376a880c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionD4c5b57fd57968cbcf7000ab93daa8dc($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section1f8be0d5f2c18eb86708f9f4eed20bda($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section24305124716f2c728e612f0a7c920fa3($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section81f756c96bb2f7e756802cd579ab78de($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section235de9e5da3405f388c44567e3bdc543($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('requests');
                $buffer .= $this->section7286d2a7c7348d47672eb54759851ec1($context, $indent, $value);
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
