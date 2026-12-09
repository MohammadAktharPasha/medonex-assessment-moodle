<?php

class __Mustache_3b04ca46f4e895b85ceb7e9c6026df2b extends Mustache_Template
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
        $buffer .= $indent . '
';
        $value = $context->find('issiteadmin');
        $buffer .= $this->section463edab94dbb9dac5bc7cc9718c0db1b($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '<h3>';
        $value = $context->find('str');
        $buffer .= $this->section2ffbaf6259489b5a053e3b036459a64a($context, $indent, $value);
        $buffer .= '</h3>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="container-fluid p-0">
';
        $buffer .= $indent . '    <div class="row no-gutters">
';
        $buffer .= $indent . '        <!-- Remove any additional margins or padding here -->
';
        $buffer .= $indent . '        <div class="col-lg-3 col-md-5 ">
';
        $buffer .= $indent . '            <table class="generaltable generalbox reporttable" cellpadding="0" cellspacing="0" id="proctoring-table-style">
';
        $buffer .= $indent . '            <thead>
';
        $buffer .= $indent . '                <tr>
';
        $buffer .= $indent . '                    <th class = "text-center">';
        $value = $context->find('str');
        $buffer .= $this->sectionE00723baf2052e50120b976f3f652a46($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '                </tr>
';
        $buffer .= $indent . '            </thead>
';
        $buffer .= $indent . '                <tbody>
';
        $buffer .= $indent . '                    <tr>
';
        $buffer .= $indent . '                        <td class="text-center">
';
        $buffer .= $indent . '                            <img src="';
        $value = $this->resolveValue($context->find('userimageurl'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" alt="User Picture"class="img-fluid" id="proctoring-profile-img">
';
        $buffer .= $indent . '                        </td>
';
        $buffer .= $indent . '                    </tr>
';
        $buffer .= $indent . '                    <tr>
';
        $buffer .= $indent . '                        <td class="text-center font-weight-bold">';
        $value = $this->resolveValue($context->find('firstname'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= ' ';
        $value = $this->resolveValue($context->find('lastname'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</td>
';
        $buffer .= $indent . '                    </tr>
';
        $buffer .= $indent . '                    <tr>
';
        $buffer .= $indent . '                        <td class="text-center font-weight-bold">';
        $value = $this->resolveValue($context->find('email'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</td>
';
        $buffer .= $indent . '                    </tr>
';
        $value = $context->find('fcmethod');
        $buffer .= $this->sectionD31c6c7f615a8c1b3d4beb414951fd37($context, $indent, $value);
        $buffer .= $indent . '                </tbody>
';
        $buffer .= $indent . '            </table>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    
';
        $buffer .= $indent . '        <div class=" col-lg-9 col-md-7 ">
';
        $buffer .= $indent . '            <table class="generaltable generalbox reporttable" cellpadding="0" cellspacing="0" id="proctoring-table-style">
';
        $buffer .= $indent . '            <thead>
';
        $buffer .= $indent . '                <tr>
';
        $buffer .= $indent . '                    <th class = "text-center" >';
        $value = $context->find('str');
        $buffer .= $this->section97fe5f8fa25ba94f282c3d4ec5336fea($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '                </tr>
';
        $buffer .= $indent . '            </thead>
';
        $buffer .= $indent . '            <tbody id = "proctoring-table-body"  >
';
        $value = $context->find('data');
        $buffer .= $this->section923de0001b2c72b777dba1085fafb6a5($context, $indent, $value);
        $buffer .= $indent . '            </tbody>
';
        $buffer .= $indent . '            </table>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionAf168fa802d05d7892a0376434b3f6c1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userimagenotuploaded, quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userimagenotuploaded, quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section45667c26543b411cb0a5f00908f11ae3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'uploadimagehere, quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'uploadimagehere, quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section463edab94dbb9dac5bc7cc9718c0db1b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
         <div class="alert alert-warning" role="alert" >
            <h1 class="proctoring-custom-warning-message">{{#str}}userimagenotuploaded, quizaccess_proctoring{{/str}}</h1>
            <a href="{{redirecturl}}" class="proctoring-custom-upload-link">{{#str}}uploadimagehere, quizaccess_proctoring{{/str}}</a>
        </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '         <div class="alert alert-warning" role="alert" >
';
                $buffer .= $indent . '            <h1 class="proctoring-custom-warning-message">';
                $value = $context->find('str');
                $buffer .= $this->sectionAf168fa802d05d7892a0376434b3f6c1($context, $indent, $value);
                $buffer .= '</h1>
';
                $buffer .= $indent . '            <a href="';
                $value = $this->resolveValue($context->find('redirecturl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" class="proctoring-custom-upload-link">';
                $value = $context->find('str');
                $buffer .= $this->section45667c26543b411cb0a5f00908f11ae3($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2ffbaf6259489b5a053e3b036459a64a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'picturesusedreport, quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'picturesusedreport, quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE00723baf2052e50120b976f3f652a46(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'name, quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'name, quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3dc59b2aa542a9f9865a9be13546ae45(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'analyzimage, quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'analyzimage, quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD31c6c7f615a8c1b3d4beb414951fd37(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                     <tr>
                        <td class = "text-center"><a href="{{analyzeurl}}" class="btn btn-primary text-center">{{#str}}analyzimage, quizaccess_proctoring{{/str}}</a></td>
                    </tr>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                     <tr>
';
                $buffer .= $indent . '                        <td class = "text-center"><a href="';
                $value = $this->resolveValue($context->find('analyzeurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" class="btn btn-primary text-center">';
                $value = $context->find('str');
                $buffer .= $this->section3dc59b2aa542a9f9865a9be13546ae45($context, $indent, $value);
                $buffer .= '</a></td>
';
                $buffer .= $indent . '                    </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section97fe5f8fa25ba94f282c3d4ec5336fea(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'webcampicture, quizaccess_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'webcampicture, quizaccess_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section533c323db4d79b0e7185fd666e6e7b26(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <a href="{{image_url}}" data-lightbox="proc-images" data-title="{{name}}">
                                <img id="{{img_id}}" class="proctoring-border-color-{{border_color}}"  width="100" 
                                    src="{{image_url}}" alt="{{name}}" data-lightbox="{{lightbox_data}}">
                            </a>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <a href="';
                $value = $this->resolveValue($context->find('image_url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" data-lightbox="proc-images" data-title="';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                                <img id="';
                $value = $this->resolveValue($context->find('img_id'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" class="proctoring-border-color-';
                $value = $this->resolveValue($context->find('border_color'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"  width="100" 
';
                $buffer .= $indent . '                                    src="';
                $value = $this->resolveValue($context->find('image_url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" alt="';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" data-lightbox="';
                $value = $this->resolveValue($context->find('lightbox_data'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                            </a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section923de0001b2c72b777dba1085fafb6a5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr class="p-0 m-0">
                    <td class="p-0 m-0">{{name}}</td>
                    <td class="p-0 m-0">
                        {{#image_url}}
                            <a href="{{image_url}}" data-lightbox="proc-images" data-title="{{name}}">
                                <img id="{{img_id}}" class="proctoring-border-color-{{border_color}}"  width="100" 
                                    src="{{image_url}}" alt="{{name}}" data-lightbox="{{lightbox_data}}">
                            </a>
                        {{/image_url}}
                    </td>
                </tr>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr class="p-0 m-0">
';
                $buffer .= $indent . '                    <td class="p-0 m-0">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td class="p-0 m-0">
';
                $value = $context->find('image_url');
                $buffer .= $this->section533c323db4d79b0e7185fd666e6e7b26($context, $indent, $value);
                $buffer .= $indent . '                    </td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
