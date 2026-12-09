<?php

class __Mustache_ca1d72f2a9614ffe7d92636be913c818 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div id="main" >
';
        $buffer .= $indent . '    <h2>';
        $value = $this->resolveValue($context->find('quizname'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</h2>
';
        $buffer .= $indent . '   <div class="box generalbox adminerror p-y-1">
';
        $buffer .= $indent . '        ';
        $value = $this->resolveValue($context->find('proctoringsummary'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '
';
        $buffer .= $indent . '   </div>
';
        $buffer .= $indent . '   <br/>
';
        $buffer .= $indent . '   <div class="mb-3">
';
        $buffer .= $indent . '    <a href="';
        $value = $this->resolveValue($context->find('backbutton'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" type="button" class="btn btn-secondary">';
        $value = $context->find('str');
        $buffer .= $this->section2e5b9807c907e5251dbf49c415b75175($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '       <div class="container-fluid mb-3 p-1 m-1">
';
        $buffer .= $indent . '        <div class="row d-flex justify-content-between align-items-start flex-wrap p-0">
';
        $buffer .= $indent . '            <div class="col-8 p-0">
';
        $buffer .= $indent . '                <form action="';
        $value = $this->resolveValue($context->find('url'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" class="d-flex flex-wrap align-items-start p-0">
';
        $buffer .= $indent . '                    <input type="hidden" id="courseid" name="courseid" value="';
        $value = $this->resolveValue($context->find('courseid'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '                    <input type="hidden" id="cmid" name="cmid" value="';
        $value = $this->resolveValue($context->find('cmid'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '                    <input type="text"
';
        $buffer .= $indent . '                           class="form-control ml-2"
';
        $buffer .= $indent . '                           id="searchKey"
';
        $buffer .= $indent . '                           name="searchKey"
';
        $buffer .= $indent . '                           placeholder="';
        $value = $this->resolveValue($context->find('searchplaceholder'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '"
';
        $buffer .= $indent . '                           value="';
        $value = $this->resolveValue($context->find('searchkey'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '                    <button type="submit" class="btn btn-primary ml-2" name="submitType" value="Search">';
        $value = $this->resolveValue($context->find('searchbuttontext'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</button>
';
        $buffer .= $indent . '
';
        $value = $context->find('showclearbutton');
        $buffer .= $this->section2a94062c84e1c0bbf05d6ab930cfa3dc($context, $indent, $value);
        $buffer .= $indent . '                </form>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <div class="col-md-auto mt-2 mt-md-0 text-md-end me-0 pe-0">
';
        $value = $context->find('settingsbtn');
        $buffer .= $this->section3f9fb249dc659b7ee4c5eac4cd4391e8($context, $indent, $value);
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $value = $context->find('checkrow');
        $buffer .= $this->section52a725aed3cf01c910811b7a6a567488($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('checkrow');
        if (empty($value)) {
            
            $buffer .= $indent . '<div class="alert alert-info text-center" role="alert">
';
            $buffer .= $indent . '   ';
            $value = $context->find('str');
            $buffer .= $this->section76624a8378a5a8a15bedd33d8da09cc2($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '</div>
';
        }

        return $buffer;
    }

    private function section2e5b9807c907e5251dbf49c415b75175(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'back,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'back,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2a94062c84e1c0bbf05d6ab930cfa3dc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <button type="submit" class="btn btn-secondary ml-2" name="submitType" value="Clear">{{clearbuttontext}}</button>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <button type="submit" class="btn btn-secondary ml-2" name="submitType" value="Clear">';
                $value = $this->resolveValue($context->find('clearbuttontext'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</button>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEad14609c4014e2d1551978633c0abd5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'course_proctoring_summary,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'course_proctoring_summary,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3f9fb249dc659b7ee4c5eac4cd4391e8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <a class="btn btn-primary" href="{{settingspageurl}}">{{#str}}course_proctoring_summary,quizaccess_proctoring{{/str}}</a>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <a class="btn btn-primary" href="';
                $value = $this->resolveValue($context->find('settingspageurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->sectionEad14609c4014e2d1551978633c0abd5($context, $indent, $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9a244272614cf39d07b9958f562795ca(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'user,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'user,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBdd48a1bc5187ecad8acb27e9df7c60d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'email,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'email,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB97125ef85e1358268edb056b6a5b814(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'dateverified,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'dateverified,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD51363d6e1ccd14796c1fd3258b4fc80(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'identity_mismatch_label,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'identity_mismatch_label,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF31efd6d513fdc0a232ce80f95fa2237(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'actions,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'actions,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section84edf907c9e8c0735da1e7ecdeb9d0bb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'notfoundtext,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'notfoundtext,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section188c99bfd27bcac39be436f3c49f3b20(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                {{#str}}notfoundtext,quizaccess_proctoring{{/str}}         
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                ';
                $value = $context->find('str');
                $buffer .= $this->section84edf907c9e8c0735da1e7ecdeb9d0bb($context, $indent, $value);
                $buffer .= '         
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCfa357955d574d078177f9c6f358ca86(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'foundtext,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'foundtext,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section63b8bc2b88f342d4592edb67bc9d1225(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <tr>
        <td><a href="{{userlink}}" target="_blank">{{fullname}}</a></td>
        <td>{{email}}</td>
        <td>{{timemodified}}</td>
        <td>
            {{#warningicon}}
                {{#str}}notfoundtext,quizaccess_proctoring{{/str}}         
            {{/warningicon}}
             {{^warningicon}}
                ⚠️ {{#str}}foundtext,quizaccess_proctoring{{/str}}        
            {{/warningicon}}
        </td>
        <td>
            {{{actionmenu}}}
        </td>
    </tr>
    </tbody>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <tr>
';
                $buffer .= $indent . '        <td><a href="';
                $value = $this->resolveValue($context->find('userlink'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" target="_blank">';
                $value = $this->resolveValue($context->find('fullname'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a></td>
';
                $buffer .= $indent . '        <td>';
                $value = $this->resolveValue($context->find('email'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '        <td>';
                $value = $this->resolveValue($context->find('timemodified'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '        <td>
';
                $value = $context->find('warningicon');
                $buffer .= $this->section188c99bfd27bcac39be436f3c49f3b20($context, $indent, $value);
                $value = $context->find('warningicon');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                ⚠️ ';
                    $value = $context->find('str');
                    $buffer .= $this->sectionCfa357955d574d078177f9c6f358ca86($context, $indent, $value);
                    $buffer .= '        
';
                }
                $buffer .= $indent . '        </td>
';
                $buffer .= $indent . '        <td>
';
                $buffer .= $indent . '            ';
                $value = $this->resolveValue($context->find('actionmenu'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '        </td>
';
                $buffer .= $indent . '    </tr>
';
                $buffer .= $indent . '    </tbody>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section52a725aed3cf01c910811b7a6a567488(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
<table class="table">
<thead>
        <tr class="table-info">
            <th>{{#str}}user,quizaccess_proctoring{{/str}}</th>
            <th>{{#str}}email,quizaccess_proctoring{{/str}}</th>
            <th>{{#str}}dateverified,quizaccess_proctoring{{/str}}</th>
            <th>{{#str}}identity_mismatch_label,quizaccess_proctoring{{/str}}</th>
            <th>{{#str}}actions,quizaccess_proctoring{{/str}}</th>
        </tr>
    </thead>
<tbody>
{{#rows}}
    <tr>
        <td><a href="{{userlink}}" target="_blank">{{fullname}}</a></td>
        <td>{{email}}</td>
        <td>{{timemodified}}</td>
        <td>
            {{#warningicon}}
                {{#str}}notfoundtext,quizaccess_proctoring{{/str}}         
            {{/warningicon}}
             {{^warningicon}}
                ⚠️ {{#str}}foundtext,quizaccess_proctoring{{/str}}        
            {{/warningicon}}
        </td>
        <td>
            {{{actionmenu}}}
        </td>
    </tr>
    </tbody>
{{/rows}}
</table>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '<table class="table">
';
                $buffer .= $indent . '<thead>
';
                $buffer .= $indent . '        <tr class="table-info">
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->section9a244272614cf39d07b9958f562795ca($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionBdd48a1bc5187ecad8acb27e9df7c60d($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionB97125ef85e1358268edb056b6a5b814($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionD51363d6e1ccd14796c1fd3258b4fc80($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionF31efd6d513fdc0a232ce80f95fa2237($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '        </tr>
';
                $buffer .= $indent . '    </thead>
';
                $buffer .= $indent . '<tbody>
';
                $value = $context->find('rows');
                $buffer .= $this->section63b8bc2b88f342d4592edb67bc9d1225($context, $indent, $value);
                $buffer .= $indent . '</table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section76624a8378a5a8a15bedd33d8da09cc2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'examdata,quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'examdata,quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
