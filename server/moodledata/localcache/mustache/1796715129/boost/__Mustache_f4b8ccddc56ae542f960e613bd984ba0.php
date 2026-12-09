<?php

class __Mustache_f4b8ccddc56ae542f960e613bd984ba0 extends Mustache_Template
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
        $buffer .= $indent . '    <form method="get">
';
        $value = $context->find('userid');
        $buffer .= $this->sectionEa788007703f392c549316e0d5ece313($context, $indent, $value);
        $buffer .= $indent . '        <div class="form-group">
';
        $buffer .= $indent . '            <label for="kopere_dashboard-reportcard-courseid">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section7da19c9e1605ae44556597dbae65c72a($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </label>
';
        $buffer .= $indent . '            <select class="form-control" id="kopere_dashboard-reportcard-courseid" name="courseid" required
';
        $buffer .= $indent . '                    onchange="this.form.submit()">
';
        $buffer .= $indent . '                <option value="">';
        $value = $context->find('str');
        $buffer .= $this->section87947212305df4a4ca3539ecd004afb7($context, $indent, $value);
        $buffer .= '</option>
';
        $value = $context->find('courses');
        $buffer .= $this->sectionF07b5419274a760317f6b94f0e81ee2f($context, $indent, $value);
        $buffer .= $indent . '            </select>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <button type="submit" style="display:none"></button>
';
        $buffer .= $indent . '    </form>
';
        $buffer .= $indent . '
';
        $value = $context->find('hascourses');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-info" style="margin-top: 16px;">
';
            $buffer .= $indent . '            ';
            $value = $context->find('str');
            $buffer .= $this->section1b0ceb097bcf0cb06f505292556badff($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '        </div>
';
        }
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $value = $context->find('coursename');
        $buffer .= $this->sectionC6167640bab0219590c0cc22db5b81df($context, $indent, $value);

        return $buffer;
    }

    private function sectionEa788007703f392c549316e0d5ece313(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <input type="hidden" name="userid" value="{{{userid}}}">
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <input type="hidden" name="userid" value="';
                $value = $this->resolveValue($context->find('userid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7da19c9e1605ae44556597dbae65c72a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'select_course, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'select_course, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section87947212305df4a4ca3539ecd004afb7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'select_course_placeholder, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'select_course_placeholder, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9e2875c627d2dbad7c957250bbb623f7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'selected';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'selected';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF07b5419274a760317f6b94f0e81ee2f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <option value="{{{id}}}" {{#selected}}selected{{/selected}}>{{{fullname}}}</option>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <option value="';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" ';
                $value = $context->find('selected');
                $buffer .= $this->section9e2875c627d2dbad7c957250bbb623f7($context, $indent, $value);
                $buffer .= '>';
                $value = $this->resolveValue($context->find('fullname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</option>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1b0ceb097bcf0cb06f505292556badff(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'nocourses, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'nocourses, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2755607cd5ee21156a295e34514d4ffd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                <div class="text-muted" style="font-size: 13px;">{{{email}}}</div>
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                <div class="text-muted" style="font-size: 13px;">';
                $value = $this->resolveValue($context->find('email'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5ab474f2c26f9577866e22b0bd727275(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <div style="display:flex; gap:12px; align-items:center; margin-top: 12px;">
                        <a href="{{{profileurl}}}">
                            <img src="{{{picture}}}" alt="{{{name}}}"
                                 style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover;">
                        </a>
                        <div>
                            <div style="font-weight: 700; line-height: 1.2;">{{{name}}}</div>
                            {{#email}}
                                <div class="text-muted" style="font-size: 13px;">{{{email}}}</div>
                            {{/email}}
                        </div>
                    </div>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <div style="display:flex; gap:12px; align-items:center; margin-top: 12px;">
';
                $buffer .= $indent . '                        <a href="';
                $value = $this->resolveValue($context->find('profileurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                            <img src="';
                $value = $this->resolveValue($context->find('picture'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" alt="';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                 style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover;">
';
                $buffer .= $indent . '                        </a>
';
                $buffer .= $indent . '                        <div>
';
                $buffer .= $indent . '                            <div style="font-weight: 700; line-height: 1.2;">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $value = $context->find('email');
                $buffer .= $this->section2755607cd5ee21156a295e34514d4ffd($context, $indent, $value);
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '                    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA4f8d51893e3826fae0d54e20570e759(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'grade_item, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'grade_item, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section212893e296240bbfdbb2c26c2c1f0beb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'grade_type, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'grade_type, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA28cc8d478cfe9caafbae6d15937dfba(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'grade_value, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'grade_value, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE5e61bbfcca63b8e63f7d41a8099c9d9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'grade_range, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'grade_range, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section98b1a920da0698667936784d13bd7386(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <a href="{{{itemurl}}}" target="_blank" rel="noopener noreferrer">{{{itemname}}}</a>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <a href="';
                $value = $this->resolveValue($context->find('itemurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" target="_blank" rel="noopener noreferrer">';
                $value = $this->resolveValue($context->find('itemname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4ec72c46a12e5ca52ac84729846283f9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>
                    {{#itemurl}}
                        <a href="{{{itemurl}}}" target="_blank" rel="noopener noreferrer">{{{itemname}}}</a>
                    {{/itemurl}}
                    {{^itemurl}}
                        {{{itemname}}}
                    {{/itemurl}}
                </td>
                <td>{{{itemtype}}}</td>
                <td><strong>{{{gradevalue}}}</strong></td>
                <td>{{{graderange}}}</td>
            </tr>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <td>
';
                $value = $context->find('itemurl');
                $buffer .= $this->section98b1a920da0698667936784d13bd7386($context, $indent, $value);
                $value = $context->find('itemurl');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        ';
                    $value = $this->resolveValue($context->find('itemname'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '
';
                }
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('itemtype'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td><strong>';
                $value = $this->resolveValue($context->find('gradevalue'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong></td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('graderange'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '            </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5b8c7ede59b763844741990ecb002591(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'nogradesinselectedcourse, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'nogradesinselectedcourse, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section350dbc926ada337736edc18c0e9495ed(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'finalgrade_label, koperedashboard_reportcard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'finalgrade_label, koperedashboard_reportcard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC6167640bab0219590c0cc22db5b81df(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card">
        <div style="display:flex; justify-content: space-between; gap: 16px; align-items: start; flex-wrap: wrap;">
            <div>
                <h4 style="margin-bottom: 4px;">{{{coursename}}}</h4>

                {{#student}}
                    <div style="display:flex; gap:12px; align-items:center; margin-top: 12px;">
                        <a href="{{{profileurl}}}">
                            <img src="{{{picture}}}" alt="{{{name}}}"
                                 style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover;">
                        </a>
                        <div>
                            <div style="font-weight: 700; line-height: 1.2;">{{{name}}}</div>
                            {{#email}}
                                <div class="text-muted" style="font-size: 13px;">{{{email}}}</div>
                            {{/email}}
                        </div>
                    </div>
                {{/student}}
            </div>
        </div>
    </div>

    <table class="table table-striped kopere_dashboard-card-table" style="margin-top: 16px;">
        <thead>
        <tr>
            <th>{{#str}}grade_item, koperedashboard_reportcard{{/str}}</th>
            <th>{{#str}}grade_type, koperedashboard_reportcard{{/str}}</th>
            <th>{{#str}}grade_value, koperedashboard_reportcard{{/str}}</th>
            <th>{{#str}}grade_range, koperedashboard_reportcard{{/str}}</th>
        </tr>
        </thead>
        <tbody>
        {{#grades}}
            <tr>
                <td>
                    {{#itemurl}}
                        <a href="{{{itemurl}}}" target="_blank" rel="noopener noreferrer">{{{itemname}}}</a>
                    {{/itemurl}}
                    {{^itemurl}}
                        {{{itemname}}}
                    {{/itemurl}}
                </td>
                <td>{{{itemtype}}}</td>
                <td><strong>{{{gradevalue}}}</strong></td>
                <td>{{{graderange}}}</td>
            </tr>
        {{/grades}}
        {{^hasgrades}}
            <tr>
                <td colspan="4" class="text-muted">
                    {{#str}}nogradesinselectedcourse, koperedashboard_reportcard{{/str}}
                </td>
            </tr>
        {{/hasgrades}}
        </tbody>
        <tfoot>
        <tr>
            <th colspan="2">{{#str}}finalgrade_label, koperedashboard_reportcard{{/str}}</th>
            <th>{{{finalgrade}}}</th>
            <th>{{{finalgraderange}}}</th>
        </tr>
        </tfoot>
    </table>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
                $buffer .= $indent . '        <div style="display:flex; justify-content: space-between; gap: 16px; align-items: start; flex-wrap: wrap;">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h4 style="margin-bottom: 4px;">';
                $value = $this->resolveValue($context->find('coursename'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</h4>
';
                $buffer .= $indent . '
';
                $value = $context->find('student');
                $buffer .= $this->section5ab474f2c26f9577866e22b0bd727275($context, $indent, $value);
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <table class="table table-striped kopere_dashboard-card-table" style="margin-top: 16px;">
';
                $buffer .= $indent . '        <thead>
';
                $buffer .= $indent . '        <tr>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionA4f8d51893e3826fae0d54e20570e759($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->section212893e296240bbfdbb2c26c2c1f0beb($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionA28cc8d478cfe9caafbae6d15937dfba($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionE5e61bbfcca63b8e63f7d41a8099c9d9($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '        </tr>
';
                $buffer .= $indent . '        </thead>
';
                $buffer .= $indent . '        <tbody>
';
                $value = $context->find('grades');
                $buffer .= $this->section4ec72c46a12e5ca52ac84729846283f9($context, $indent, $value);
                $value = $context->find('hasgrades');
                if (empty($value)) {
                    
                    $buffer .= $indent . '            <tr>
';
                    $buffer .= $indent . '                <td colspan="4" class="text-muted">
';
                    $buffer .= $indent . '                    ';
                    $value = $context->find('str');
                    $buffer .= $this->section5b8c7ede59b763844741990ecb002591($context, $indent, $value);
                    $buffer .= '
';
                    $buffer .= $indent . '                </td>
';
                    $buffer .= $indent . '            </tr>
';
                }
                $buffer .= $indent . '        </tbody>
';
                $buffer .= $indent . '        <tfoot>
';
                $buffer .= $indent . '        <tr>
';
                $buffer .= $indent . '            <th colspan="2">';
                $value = $context->find('str');
                $buffer .= $this->section350dbc926ada337736edc18c0e9495ed($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $this->resolveValue($context->find('finalgrade'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $this->resolveValue($context->find('finalgraderange'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '        </tr>
';
                $buffer .= $indent . '        </tfoot>
';
                $buffer .= $indent . '    </table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
