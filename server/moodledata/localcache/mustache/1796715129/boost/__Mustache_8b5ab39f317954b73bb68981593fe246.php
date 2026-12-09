<?php

class __Mustache_8b5ab39f317954b73bb68981593fe246 extends Mustache_Template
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
        $buffer .= $indent . '<div class="container">
';
        $buffer .= $indent . '    <!-- Header Section -->
';
        $buffer .= $indent . '    <div class="row">
';
        $buffer .= $indent . '        <div class="col font-weight-bold">
';
        $value = $context->find('header');
        $buffer .= $this->section9dd652bb593359d4f8925980167fd971($context, $indent, $value);
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- Proctoring Statement Section -->
';
        $buffer .= $indent . '    <div class="row">
';
        $buffer .= $indent . '        <div class="col font-weight-bold">
';
        $value = $context->find('proctoringstatement');
        $buffer .= $this->section084e435a1f7c433c1802e0e28bc03044($context, $indent, $value);
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- Video and Canvas Section -->
';
        $buffer .= $indent . '    <div class="row">
';
        $buffer .= $indent . '        <div class="col">
';
        $buffer .= $indent . '            <div class="container-fluid">
';
        $buffer .= $indent . '                <div class="row justify-content-center align-items-center">
';
        $buffer .= $indent . '                    <div class="col-12 bg-light border rounded p-3">
';
        $buffer .= $indent . '                        <video 
';
        $buffer .= $indent . '                            id="video" 
';
        $buffer .= $indent . '                            class="img-fluid bg-dark proctoring-video-modal">
';
        $value = $context->find('videonotavailable');
        $buffer .= $this->section4ebffea734204da7a6827410f3a2f941($context, $indent, $value);
        $buffer .= $indent . '                        </video>
';
        $buffer .= $indent . '                    </div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '            <canvas id="canvas" class="d-none"></canvas>
';
        $buffer .= $indent . '            <img 
';
        $buffer .= $indent . '                id="photo" 
';
        $buffer .= $indent . '                class="d-none mt-3 img-fluid"
';
        $buffer .= $indent . '                alt="';
        $value = $this->resolveValue($context->find('photoalt'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" />
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section9dd652bb593359d4f8925980167fd971(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                * {{{header}}}
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                * ';
                $value = $this->resolveValue($context->find('header'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section084e435a1f7c433c1802e0e28bc03044(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                {{{proctoringstatement}}}
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('proctoringstatement'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4ebffea734204da7a6827410f3a2f941(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                {{{videonotavailable}}}
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                ';
                $value = $this->resolveValue($context->find('videonotavailable'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
