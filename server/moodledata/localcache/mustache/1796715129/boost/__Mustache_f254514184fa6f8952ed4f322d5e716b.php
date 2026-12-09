<?php

class __Mustache_f254514184fa6f8952ed4f322d5e716b extends Mustache_Template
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
        $buffer .= $indent . '            <label for="kopere_dashboard-courses-search">';
        $value = $context->find('str');
        $buffer .= $this->section71d3d14ab797ac6f68fad64ca8e12230($context, $indent, $value);
        $buffer .= '</label>
';
        $buffer .= $indent . '            <div class="input-group">
';
        $buffer .= $indent . '                <input type="text"
';
        $buffer .= $indent . '                       id="kopere_dashboard-courses-search"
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
        $buffer .= $indent . '                    <button type="button" class="btn btn-primary" id="kopere_dashboard-courses-search-btn">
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
        $buffer .= $indent . '            <div id="kopere_dashboard-courses-suggest"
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
        $buffer .= $this->section0c8cf91e3092cde525151554ca8e9d0f($context, $indent, $value);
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

    private function section71d3d14ab797ac6f68fad64ca8e12230(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'search_label, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'search_label, koperedashboard_courses';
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

    private function section97140d45e2e3bc45ac905b3dc9248ec7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_id, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_id, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section949160a80522ba95adbf499236ea8097(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_fullname, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_fullname, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7ce91b6f707460e8fa16ac3ee97d363b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_shortname, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_shortname, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section99d28d835bc0274a1bcc114161461099(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_category, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_category, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section87791d1794d827abfca14e98d21ba49a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_visible, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_visible, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC0aa04093baa72e54987d098945ae270(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_modified, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_modified, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4af2614e646f09cf13f9c41c8977b33f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_actions, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_actions, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBfbda6a4b6357efd5fe61686aeed94b5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'yes, core';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'yes, core';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE9d744b3ce86f528f9b563a45abb3fbc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <span class="badge text-bg-success">{{#str}}yes, core{{/str}}</span>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <span class="badge text-bg-success">';
                $value = $context->find('str');
                $buffer .= $this->sectionBfbda6a4b6357efd5fe61686aeed94b5($context, $indent, $value);
                $buffer .= '</span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0cc29cbbc14dcf67e9ac7c5d83a47218(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'no, core';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'no, core';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD66214ce8b9cf466446434a78888870f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_open, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_open, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF0616cc74e78309d5506fb57a4db4ed4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_open_course, koperedashboard_courses';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_open_course, koperedashboard_courses';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section87b6b68b4b48f3f3d9092269a284990c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr class="{{^visible}}table-warning{{/visible}}">
                    <td>{{{id}}}</td>
                    <td><strong><a href="{{{viewurl}}}">{{{fullname}}}</a></strong></td>
                    <td>{{{shortname}}}</td>
                    <td>{{{category}}}</td>
                    <td>
                        {{#visible}}
                            <span class="badge text-bg-success">{{#str}}yes, core{{/str}}</span>
                        {{/visible}}
                        {{^visible}}
                            <span class="badge text-bg-secondary">{{#str}}no, core{{/str}}</span>
                        {{/visible}}
                    </td>
                    <td>{{{modified}}}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{{viewurl}}}">
                            {{#str}}action_open, koperedashboard_courses{{/str}}</a>
                        <a class="btn btn-secondary btn-sm" href="{{{courseurl}}}">
                            {{#str}}action_open_course, koperedashboard_courses{{/str}}</a>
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
                $value = $context->find('visible');
                if (empty($value)) {
                    
                    $buffer .= 'table-warning';
                }
                $buffer .= '">
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td><strong><a href="';
                $value = $this->resolveValue($context->find('viewurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('fullname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a></strong></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('shortname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('category'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>
';
                $value = $context->find('visible');
                $buffer .= $this->sectionE9d744b3ce86f528f9b563a45abb3fbc($context, $indent, $value);
                $value = $context->find('visible');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                            <span class="badge text-bg-secondary">';
                    $value = $context->find('str');
                    $buffer .= $this->section0cc29cbbc14dcf67e9ac7c5d83a47218($context, $indent, $value);
                    $buffer .= '</span>
';
                }
                $buffer .= $indent . '                    </td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('modified'), $context);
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
                $buffer .= $this->sectionD66214ce8b9cf466446434a78888870f($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                        <a class="btn btn-secondary btn-sm" href="';
                $value = $this->resolveValue($context->find('courseurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->sectionF0616cc74e78309d5506fb57a4db4ed4($context, $indent, $value);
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

    private function section0c8cf91e3092cde525151554ca8e9d0f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-table">
            <thead>
            <tr>
                <th style="width: 70px;">{{#str}}col_id, koperedashboard_courses{{/str}}</th>
                <th>{{#str}}col_fullname, koperedashboard_courses{{/str}}</th>
                <th>{{#str}}col_shortname, koperedashboard_courses{{/str}}</th>
                <th>{{#str}}col_category, koperedashboard_courses{{/str}}</th>
                <th style="width: 110px;">{{#str}}col_visible, koperedashboard_courses{{/str}}</th>
                <th style="width: 170px;">{{#str}}col_modified, koperedashboard_courses{{/str}}</th>
                <th style="width: 220px;">{{#str}}col_actions, koperedashboard_courses{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#results}}
                <tr class="{{^visible}}table-warning{{/visible}}">
                    <td>{{{id}}}</td>
                    <td><strong><a href="{{{viewurl}}}">{{{fullname}}}</a></strong></td>
                    <td>{{{shortname}}}</td>
                    <td>{{{category}}}</td>
                    <td>
                        {{#visible}}
                            <span class="badge text-bg-success">{{#str}}yes, core{{/str}}</span>
                        {{/visible}}
                        {{^visible}}
                            <span class="badge text-bg-secondary">{{#str}}no, core{{/str}}</span>
                        {{/visible}}
                    </td>
                    <td>{{{modified}}}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{{viewurl}}}">
                            {{#str}}action_open, koperedashboard_courses{{/str}}</a>
                        <a class="btn btn-secondary btn-sm" href="{{{courseurl}}}">
                            {{#str}}action_open_course, koperedashboard_courses{{/str}}</a>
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
                
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-table">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <th style="width: 70px;">';
                $value = $context->find('str');
                $buffer .= $this->section97140d45e2e3bc45ac905b3dc9248ec7($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section949160a80522ba95adbf499236ea8097($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section7ce91b6f707460e8fa16ac3ee97d363b($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section99d28d835bc0274a1bcc114161461099($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th style="width: 110px;">';
                $value = $context->find('str');
                $buffer .= $this->section87791d1794d827abfca14e98d21ba49a($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th style="width: 170px;">';
                $value = $context->find('str');
                $buffer .= $this->sectionC0aa04093baa72e54987d098945ae270($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th style="width: 220px;">';
                $value = $context->find('str');
                $buffer .= $this->section4af2614e646f09cf13f9c41c8977b33f($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('results');
                $buffer .= $this->section87b6b68b4b48f3f3d9092269a284990c($context, $indent, $value);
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
